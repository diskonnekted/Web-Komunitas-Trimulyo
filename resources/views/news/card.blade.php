<div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition group flex flex-col h-full">
    <div class="relative h-48 overflow-hidden">
        @if(filter_var($news->image, FILTER_VALIDATE_URL))
            <img src="{{ $news->image }}" alt="{{ $news->title }}" 
                 class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
        @else
            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" 
                 class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
        @endif
        <div class="absolute top-4 left-4">
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $categoryColors[$news->category] ?? 'bg-gray-100 text-gray-800' }}">
                {{ str_replace('_', ' ', $news->category) }}
            </span>
        </div>
    </div>
    <div class="p-6 flex flex-col flex-grow">
        <div class="flex items-center text-sm text-charcoal-blue-300 mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            {{ $news->published_at->translatedFormat('d F Y') }}
        </div>
        <h3 class="text-xl font-bold text-charcoal-blue-500 mb-2 line-clamp-2 group-hover:text-verdigris-500 transition">
            {{ $news->title }}
        </h3>
        <p class="text-charcoal-blue-400 mb-4 line-clamp-3 text-sm flex-grow">
            {{ $news->excerpt }}
        </p>
        
        <div class="mt-auto pt-4 border-t border-charcoal-blue-100 flex items-center justify-between">
            <div class="flex items-center text-sm text-charcoal-blue-400">
                <svg class="w-4 h-4 mr-1 text-charcoal-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="truncate max-w-[150px]">
                    @if($news->community)
                        <a href="{{ route('communities.show', $news->community) }}" class="hover:text-verdigris-500 hover:underline">
                            {{ $news->community->name }}
                        </a>
                    @else
                        {{ $news->author }}
                    @endif
                </span>
            </div>
            
            <a href="{{ route('news.show', $news) }}" class="text-verdigris-500 font-semibold text-sm hover:text-verdigris-600 flex items-center">
                Baca Selengkapnya
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>
    </div>
</div>
