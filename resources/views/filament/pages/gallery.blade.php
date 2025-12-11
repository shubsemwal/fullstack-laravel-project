<x-filament::page>
    <h1 class="text-2xl font-bold mb-4">Event Gallery</h1>

    {{-- Events List --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        @foreach ($events as $event)
            <div x-data="{ open: false }" class="border rounded-lg p-4 shadow">
                <div @click="open = !open" class="cursor-pointer">
                    <h2 class="font-semibold text-lg">{{ $event->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $event->date }}</p>
                    <p class="mb-2">{{ $event->location }}</p>
                </div>

                @if (is_array($event->event_pictures))
                    <div x-show="open" x-transition class="grid grid-cols-2 gap-2 mt-2">
                        @foreach ($event->event_pictures as $picture)
                            <img src="{{ asset('storage/' . $picture) }}" alt="Event Image"
                                class="rounded-lg w-full h-32 object-cover">
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Laravel File Manager Images --}}
    <h2 class="text-xl font-bold mb-4">File Manager Images</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach ($lfmImages as $img)
            <div class="border rounded-lg overflow-hidden shadow">
                <p>{{ basename($img) }}</p>
                <img src="{{ asset('storage/' . $img) }}" alt="LFM Image" class="w-full h-32 object-cover">
            </div>
        @endforeach
    </div>
</x-filament::page>
