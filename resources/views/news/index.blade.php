{{-- resources/views/news/index.blade.php --}}
<x-app-layout>
    <x-slot name="title">News - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-16 bg-news-bg bg-cover bg-center">
        <div class="container-custom">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">News Update</h1>
            <p class="text-xl text-gray-300">Stay informed with our latest news and announcements</p>
        </div>
    </section>


    {{-- Main Content --}}
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Main News List --}}
                <div class="lg:col-span-2">
                {{-- Search Bar --}}
                    <div class="mb-8">
                        <form action="{{ route('news.index') }}" method="GET" class="flex gap-0">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}"
                                placeholder="Search news..." 
                                class="flex-1 py-3 px-4 rounded-l-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                            >
                            <button type="submit" class="bg-primary-600 text-white px-5 flex items-center justify-center rounded-r-lg hover:bg-primary-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    {{-- News Grid --}}
                    @if($news->count() > 0)
                        <div class="space-y-8">
                            @foreach($news as $item)
                                <article class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
                                    <div class="md:flex">
                                        @if($item->featured_image)
                                            <div class="md:w-1/3">
                                                <div class="h-64 md:h-full overflow-hidden">
                                                    <img src="{{ asset('storage/' . $item->featured_image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                                                </div>
                                            </div>
                                        @endif

                                        <div class="p-6 {{ $item->featured_image ? 'md:w-2/3' : 'w-full' }}">
                                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                {{ $item->published_at->format('F d, Y') }}
                                                
                                                <span class="mx-2">•</span>
                                                
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                {{ $item->author->name }}

                                                <span class="mx-2">•</span>
                                                
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                {{ $item->views }} views
                                            </div>

                                            <h2 class="text-2xl font-bold text-gray-900 mb-3 hover:text-primary-600 transition">
                                                <a href="{{ route('news.show', $item->slug) }}">
                                                    {{ $item->title }}
                                                </a>
                                            </h2>

                                            <p class="text-gray-600 mb-4">
                                                {{ $item->excerpt }}
                                            </p>

                                            <a href="{{ route('news.show', $item->slug) }}" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-semibold">
                                                Read More
                                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-8">
                            {{ $news->links() }}
                        </div>
                    @else
                        <div class="bg-white rounded-xl shadow-md p-12 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No news found</h3>
                            <p class="text-gray-600">Try adjusting your search criteria</p>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-1">
                    {{-- Latest News Widget --}}
                    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">
                            Latest News
                        </h3>
                        <div class="space-y-4">
                            @foreach($latestNews as $item)
                                <a href="{{ route('news.show', $item->slug) }}" class="flex items-start group">
                                    @if($item->featured_image)
                                        <img src="{{ asset('storage/' . $item->featured_image) }}" alt="{{ $item->title }}" class="w-20 h-20 object-cover rounded-lg mr-4">
                                    @else
                                        <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg mr-4 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 mb-1 line-clamp-2 group-hover:text-primary-600 transition">
                                            {{ $item->title }}
                                        </h4>
                                        <p class="text-sm text-gray-500">
                                            {{ $item->published_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Quick Links --}}
                    <div class="bg-gradient-to-br from-primary-600 to-primary-700 rounded-xl shadow-md p-6 text-white">
                        <h3 class="text-xl font-bold mb-4">Need Help?</h3>
                        <p class="text-primary-100 mb-6">
                            Contact us for more information about our services
                        </p>
                        <a href="{{ route('about') }}" class="block w-full text-center py-3 bg-white text-primary-600 rounded-lg hover:bg-gray-100 transition font-semibold">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>