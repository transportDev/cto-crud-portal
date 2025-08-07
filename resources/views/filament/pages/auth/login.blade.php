<x-filament-panels::page.simple>
    <div class="space-y-8">
        {{-- Title --}}
        <h2 class="text-center text-2xl font-bold tracking-tight">
            Network Operations Portal
        </h2>

        {{-- Logo --}}
        <div class="flex justify-center">
            <img src="{{ asset('images/telkomsel-logo.png') }}" alt="Logo" class="h-12">
        </div>

        {{-- Form --}}
        <div>
            <x-filament-panels::form wire:submit="authenticate">
                {{ $this->form }}

                <x-filament-panels::form.actions
                    :full-width="true"
                    :actions="$this->getCachedFormActions()"
                />
            </x-filament-panels::form>
        </div>

        {{-- Footer --}}
        <div class="text-center">
            <p class="text-sm text-gray-500">
                © {{ date('Y') }} PT Telekomunikasi Selular. All rights reserved.
            </p>
        </div>
    </div>
</x-filament-panels::page.simple>
