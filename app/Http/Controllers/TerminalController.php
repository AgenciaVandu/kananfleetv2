<?php

namespace App\Http\Controllers;

use App\Mail\OrderShipped;
use App\Models\Currency;
use App\Models\Order;
use App\Models\Reference;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Openpay\Data\Openpay;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Redirect;
use RealRashid\SweetAlert\Facades\Alert;

class TerminalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        /* $orders = Order::where('user_id',auth()->user()->id)->get(); */
        return view('terminal.dashboard');
    }

    public function order(Order $order)
    {
        $this->authorize('show', $order);
        $splits = $order->references->where('status', 1);
        return view('terminal.bill', compact('order', 'splits'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'splits' => 'required|array',
            'splits.*' => 'integer',
        ]);

        $order = json_decode($request->order);
        $splits = array_unique($request->splits);

        // Solo conceptos pendientes que pertenezcan a una orden del usuario autenticado
        $references = Reference::whereIn('id', $splits)
            ->where('status', Reference::PENDIENTE)
            ->whereHas('order', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->get();

        if ($references->count() !== count($splits)) {
            return Redirect::back()->withErrors(['splits' => 'Alguno de los conceptos seleccionados no está disponible para pago.']);
        }

        $x = $references->first()->currency;

        if ($references->pluck('currency')->unique()->count() > 1) {
            return Redirect::back()->withErrors(['currency_error' => 'Los conceptos deben ser de la misma divisa para poder realizar la orden de pago']);
        }

        $total = $references->sum(function ($reference) {
            return (float) $reference->amount;
        });
        $references = $references->all();

        session([
            'description' => $order->contract ?? '',
            'references' => $references,
            'total' => $total,
            'currency' => $x
        ]);

        return view('terminal.checkout', compact('total', 'splits', 'references', 'order', 'x'));
    }

    public function payment()
    {
        $references = session()->get('references', []);

        if (empty($references) || !session()->has('total')) {
            return response()->json(['error' => 'No hay conceptos seleccionados para pagar.'], 400);
        }

        \Stripe\Stripe::setApiKey(config('stripe.stripe_secret'));

        try {
            // El monto se calcula en el servidor a partir de la sesión, nunca desde el navegador
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => (int) round(session()->get('total') * 100),
                'currency' => strtolower(session()->get('currency')),
                'description' => session()->get('description'),
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
                'metadata' => [
                    'user_id' => (string) auth()->id(),
                    'reference_ids' => implode(',', collect($references)->pluck('id')->all()),
                ],
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'No fue posible iniciar el pago.'], 500);
        }

        return response()->json(['clientSecret' => $paymentIntent->client_secret]);
    }

    /**
     * Página de regreso de Stripe. Confirma el pago directamente con Stripe
     * antes de marcar los conceptos como pagados.
     */
    public function approved(Request $request)
    {
        $intentId = $request->query('payment_intent');

        if (!$intentId) {
            return redirect()->route('terminal.reject');
        }

        \Stripe\Stripe::setApiKey(config('stripe.stripe_secret'));

        try {
            $intent = \Stripe\PaymentIntent::retrieve($intentId);
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('terminal.reject');
        }

        $userId = isset($intent->metadata['user_id']) ? (string) $intent->metadata['user_id'] : '';
        $ids = isset($intent->metadata['reference_ids']) ? array_filter(explode(',', $intent->metadata['reference_ids'])) : [];

        if ($intent->status !== 'succeeded' || $userId !== (string) auth()->id() || empty($ids)) {
            return redirect()->route('terminal.reject');
        }

        $references = Reference::whereIn('id', $ids)->get();
        $pendientes = $references->where('status', Reference::PENDIENTE);

        // Si ya estaban pagados (recarga de la página), no se vuelven a mandar correos
        if ($pendientes->isNotEmpty()) {
            foreach ($pendientes as $reference) {
                $reference->status = Reference::PAGADO;
                $reference->save();
            }

            $valor = $this->tipoDeCambio();
            $destinatarios = [
                'asistente@vectiumsureste.com',
                'recheverria@etecno.com.mx',
                'jestefani@etecno.com.mx',
                auth()->user()->email,
            ];

            foreach ($destinatarios as $email) {
                try {
                    Mail::to($email)->send(new OrderShipped($references->all(), $valor));
                } catch (\Throwable $th) {
                    report($th);
                }
            }
        }

        session()->forget(['references', 'total', 'currency', 'description']);

        $r = 'succeeded';
        return view('terminal.bill-pagada', compact('r'));
    }

    /**
     * Tipo de cambio FIX de Banxico (serie SF60653). Si no hay token o la
     * consulta falla, se usa el valor guardado en la moneda base.
     */
    private function tipoDeCambio()
    {
        $currency = Currency::find(1);
        $base = $currency ? $currency->mxn : null;
        $token = config('services.banxico.token');

        if (!$token) {
            return $base;
        }

        $fecha = now()->format('Y-m-d');

        return Cache::remember('banxico_fix_' . $fecha, now()->addHours(6), function () use ($token, $base, $fecha) {
            try {
                $response = Http::timeout(5)->get(
                    "https://www.banxico.org.mx/SieAPIRest/service/v1/series/SF60653/datos/{$fecha}/{$fecha}/",
                    ['token' => $token]
                );
                $datos = $response->json('bmx.series.0.datos');

                return !empty($datos) ? end($datos)['dato'] : $base;
            } catch (\Throwable $e) {
                report($e);
                return $base;
            }
        });
    }

    public function validateChargeOpenPay(Request $request)
    {
        $idOrderOpenPay = $request->query('id');
        $references = session()->get('references', []);

        if (!$idOrderOpenPay || empty($references)) {
            return redirect()->route('terminal.reject');
        }

        try {
            $openpay = Openpay::getInstance(config('openpay.merchant_id'), config('openpay.private_key'), config('openpay.country_code'));
            $charge = $openpay->charges->get($idOrderOpenPay);
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('terminal.reject');
        }

        $voucher = Voucher::find($charge->serializableData["order_id"] ?? null);

        if ($charge->status !== 'completed' || !$voucher) {
            return redirect()->route('terminal.reject');
        }

        foreach ($references as $reference) {
            $reference = Reference::find($reference->id);
            if ($reference && $reference->status == Reference::PENDIENTE) {
                $reference->status = Reference::PAGADO;
                $reference->save();
            }
        }
        $voucher->id_openpay = $idOrderOpenPay;
        $voucher->update();

        session()->forget(['references', 'total', 'currency', 'description']);

        $r = 'succeeded';
        return view('terminal.bill-pagada', compact('r'));
    }


    public function updatePassword(Request $request)
    {
        $user = auth()->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withToastError('Contraseña actual no coincide');
        } else {
            $user->forceFill([
                'password' => Hash::make($request->password),
            ])->save();
            return back()->withToastSuccess('Contraseña actualizada con éxito');
        }
    }
}
