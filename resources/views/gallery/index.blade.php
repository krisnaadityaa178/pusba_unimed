{{-- resources/views/gallery/index.blade.php --}}
<x-app-layout>
    <x-slot name="title">Gallery - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-16 bg-news-bg bg-cover bg-center">
        <div class="container-custom">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Our Gallery</h1>
            <p class="text-xl text-gray-300">Explore our facilities, events, and activities</p>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            {{-- Category Filter --}}
            <div class="mb-8">
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('gallery.index') }}" class="px-6 py-3 rounded-lg font-semibold transition {{ !request('category') ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                        All
                    </a>
                    @foreach($categories as $key => $label)
                        <a href="{{ route('gallery.index', ['category' => $key]) }}" class="px-6 py-3 rounded-lg font-semibold transition {{ request('category') == $key ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Gallery Grid --}}
            @if($galleries->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($galleries as $gallery)
                        <div class="group relative overflow-hidden rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 bg-white" x-data="{ lightbox: false }">
                            {{-- Image --}}
                            <div class="aspect-square overflow-hidden cursor-pointer" @click="lightbox = true">
                                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            </div>

                            {{-- Overlay Info --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <h3 class="text-white font-bold text-lg mb-2">{{ $gallery->title }}</h3>
                                    @if($gallery->description)
                                        <p class="text-gray-200 text-sm mb-3 line-clamp-2">{{ $gallery->description }}</p>
                                    @endif
                                    @if($gallery->category)
                                        <span class="inline-block px-3 py-1 bg-primary-600 text-white text-xs font-semibold rounded-full">
                                            {{ ucfirst($gallery->category) }}
                                        </span>
                                    @endif
                                </div>

                                {{-- View Icon --}}
                                <div class="absolute top-4 right-4">
                                    <button @click="lightbox = true" class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white/30 transition">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Lightbox Modal --}}
                            <div x-show="lightbox" 
                                x-cloak
                                @click.away="lightbox = false"
                                @keydown.escape.window="lightbox = false"
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
                                x-transition>
                                <button @click="lightbox = false" class="absolute top-4 right-4 text-white hover:text-gray-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                                <div class="max-w-4xl max-h-full">
                                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="max-w-full max-h-[90vh] rounded-lg">
                                    <div class="bg-white/10 backdrop-blur-sm rounded-b-lg p-4 mt-2">
                                        <h3 class="text-white font-bold text-xl mb-2">{{ $gallery->title }}</h3>
                                        @if($gallery->description)
                                            <p class="text-gray-200 text-sm">{{ $gallery->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $galleries->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No images found</h3>
                    <p class="text-gray-600">Try selecting a different category</p>
                </div>
            @endif
        </div>
    </section>

    @push('styles')
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @endpush
</x-app-layout>