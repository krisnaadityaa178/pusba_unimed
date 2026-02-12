{{-- resources/views/filament/widgets/reports-widget.blade.php --}}
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Quick Actions & Reports
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($this->getQuickStats() as $stat)
                <a 
                    href="{{ $stat['url'] }}" 
                    class="block p-4 bg-white rounded-lg border border-gray-200 hover:bg-gray-50 transition"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">{{ $stat['label'] }}</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stat['value'] }}</p>
                        </div>
                        <div class="p-3 bg-{{ $stat['color'] }}-100 $stat['color'] }}-900 rounded-full">
                            <x-filament::icon 
                                icon="{{ $stat['icon'] }}" 
                                class="w-6 h-6 text-{{ $stat['color'] }}-600 $stat['color'] }}-400"
                            />
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-filament::button
                href="{{ route('filament.admin.resources.registrations.index') }}"
                icon="heroicon-o-document-text"
                color="primary"
                tag="a"
            >
                View All Registrations
            </x-filament::button>

            <x-filament::button
                href="{{ route('filament.admin.resources.test-schedules.index') }}"
                icon="heroicon-o-calendar"
                color="info"
                tag="a"
            >
                Manage Test Schedules
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>