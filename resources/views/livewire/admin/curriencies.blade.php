<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Config currencies') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-4 grid grid-cols-2 gap-4">
                    <div>
                        <x-label value="USD" />
                        <x-input type="text" wire:model.live="usd" class="w-full bg-gray-100" disabled/>
                    </div>
                    <div>
                        <x-label value="MXN" />
                        <x-input type="text" wire:model.live="mxn" class="w-full bg-gray-100" disabled/>
                    </div>
                </div>
                <p class="p-4 text-gray-400 text-sm">Tipo de cambio Interbancario a 24 hrs de apertura, Banco de México : Pesos MX por Dólar US <a href="https://www.banxico.org.mx/SieAPIRest/service/v1/doc/catalogoSeries#" class="hover:text-gray-900"><b> fuente Banco de México </b></a></p>
                <div class="flex justify-end p-4 items-center">
                    <x-action-message class="mr-3 text-green-500" on="updated">
                        Moneda actualizada
                    </x-action-message>
                    <x-button wire:click="update" disabled>
                        Actualizar
                    </x-button>
                </div>
            </div>
        </div>
    </div>
</div>
