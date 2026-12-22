<div x-data="{open:open}" class="mt-2">
    <div class="bg-gray-200 py-1 px-2 cursor-pointer" x-on:click="open=!open">
        <h2 class="text-xl text-gray-800 font-semibold">Seccion header</h2>
    </div>

    <form wire:submit.prevent="store" class="p-4" x-show="open">
        @if ($file)
            <div class="flex justify-center mt-4 mb-4">
                <img class="w-32 text-center" src="{{ $file->temporaryUrl() }}">
            </div>
        @endif

        <div class="mb-2">
            <x-label value="Text" />
            <x-input type="text" class="w-full" wire:model.live="name" />
        </div>
        <div class="mb-2">
            <x-label value="Link" />
            <x-input type="text" class="w-full" wire:model.live="link" />
        </div>
        <div class="mb-2">
            <x-label value="Text Button" />
            <x-input type="text" class="w-full" wire:model.live="text_button" />
        </div>
        <div
            class="relative h-40 rounded-lg border-dashed border-2 border-gray-200 bg-white flex justify-center items-center cursor-pointer">
            <div class="absolute">
                <div class="flex flex-col items-center cursor-pointer">
                    <i class="fa fa-cloud-upload fa-3x text-gray-200 cursor-pointer"></i>
                    <span class="block text-gray-400 font-normal cursor-pointer">Arrastra la imagen del header
                        aqui</span>
                    <span class="block text-gray-400 font-normal cursor-pointer">o</span>
                    <span class="block text-blue-400 font-normal cursor-pointer">Examina archivos</span>
                </div>
            </div>
            <input type="file" class="h-full w-full opacity-0" wire:model.live="file">
        </div>
        @error('file') <span class="error">{{ $message }}</span> @enderror

        <div class="flex flex-wrap items-center mt-4 mb-4 space-x-4">
            @if ($header->images)
                @foreach ($header->images as $image)
                    <div class="shadow-lg">
                        <div class="text-center text-sm font-semibold">
                            {{ $image->name }}
                        </div>
                        <img class="w-32 text-center mt-2" src="{{ Storage::url($image->url) }}"><br>
                        <div class="flex justify-between items-center py-2 mx-2">
                            <i class="far fa-image ml-2"></i>
                            <i wire:click="edit({{ $image->id }})"
                                class="fas fa-pencil-alt cursor-pointer text-gray-800 hover:text-blue-600 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-110"></i>
                            <i wire:click="delete({{ $image->id }})"
                                class="fas fa-trash cursor-pointer text-gray-800 hover:text-red-600 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-110"
                                alt="Eliminar"></i>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="flex justify-end mt-4">
            <x-action-message class="mr-3" on="saved">
                Agregado
            </x-action-message>
            @if ($file)
                <x-button type="submit" wire:loading.attr="disabled">Agregar
                </x-button>
            @endif
        </div>
    </form>

    <x-dialog-modal wire:model.live="editForm.open">
        <x-slot name="title">Editar aliado</x-slot>
        <x-slot name="content">
            <div class="space-y-3">
                <div class="flex mx-2">
                    <div class="w-full">
                        @if ($editImage)
                            <img src="{{ $editImage->temporaryUrl() }}" class="w-32 object-cover object-center">
                        @else
                            <img src="{{ Storage::url($editForm['url']) }}" class="w-32 object-cover object-center">
                        @endif
                    </div>

                </div>
                <div>
                    <x-label value="Text" />
                    <x-input wire:model.live="editForm.name" type="text" placeholder="Texto del banner"
                        class="w-full" />
                    <x-input-error for="editForm.link" />

                    <x-label value="Link" />
                    <x-input wire:model.live="editForm.link" type="text" placeholder="link" class="w-full" />
                    <x-input-error for="editForm.link" />

                    <x-label value="Text button" />
                    <x-input wire:model.live="editForm.text_button" type="text" placeholder="text button" class="w-full" />
                    <x-input-error for="editForm.text_button" />
                </div>
                <div>
                    <x-label value="Imagen" />
                    <x-input wire:model.live="editImage" type="file" accept="image/*" class="mt-1 w-full"
                        id="{{ $rand }}" />
                    <x-input-error for="editImage" />
                </div>
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-button wire:loading.attr="disabled" wire:target="editImage,update" wire:click="update">Actualizar
            </x-button>
        </x-slot>

    </x-dialog-modal>
</div>
