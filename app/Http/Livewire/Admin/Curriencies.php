<?php

namespace App\Http\Livewire\Admin;

use App\Models\Currency;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class Curriencies extends Component
{
    public $mxn,$usd;
    public function mount(){
        $this->mxn = Currency::find(1)->mxn;
        $this->usd = Currency::find(1)->usd;
    }

    public function update(){
        $currency = Currency::find(1);
        $currency->mxn = $this->mxn;
        $currency->save();
        $this->emit('updated');
    }



    public function render()
    {
        $currency_base = Currency::find(1);
        $token = config('services.banxico.token');

        if ($currency_base && $token) {
            $fecha = now()->format('Y-m-d');
            try {
                $datos = Http::timeout(5)->get(
                    "https://www.banxico.org.mx/SieAPIRest/service/v1/series/SF60653/datos/{$fecha}/{$fecha}/",
                    ['token' => $token]
                )->json('bmx.series.0.datos');

                if (!empty($datos)) {
                    $currency_base->update(['mxn' => end($datos)['dato']]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('livewire.admin.curriencies')->layout('layouts.app');
    }
}
