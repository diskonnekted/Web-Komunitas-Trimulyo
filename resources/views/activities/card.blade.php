<div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition group flex flex-col h-full">
    <div class="relative h-48 overflow-hidden">
        <img src="{{ $activity->featured_image }}" alt="{{ $activity->title }}" 
             class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
        <div class="absolute top-4 left-4">
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $categoryColors[$activity->category] ?? 'bg-gray-100 text-gray-800' }}">
                {{ str_replace('_', ' ', $activity->category) }}
            </span>
        </div>
    </div>
    <div class="p-6 flex flex-col flex-grow">
        <div class="flex items-center text-sm text-charcoal-blue-300 mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            {{ $activity->date->translatedFormat('d F Y, H:i') }}
        </div>
        <h3 class="text-xl font-bold text-charcoal-blue-500 mb-2 line-clamp-2 group-hover:text-verdigris-500 transition">
            {{ $activity->title }}
        </h3>
        <p class="text-charcoal-blue-400 mb-4 line-clamp-2 text-sm flex-grow">
            {{ \Illuminate\Support\Str::limit(strip_tags($activity->description), 150) }}
        </p>
        
        <div class="mt-auto pt-4 border-t border-charcoal-blue-100">
             <div class="flex items-center mb-2 text-sm text-charcoal-blue-400">
                <svg class="w-4 h-4 mr-2 text-charcoal-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="truncate">
                    @if($activity->community)
                        <a href="{{ route('communities.show', $activity->community) }}" class="hover:text-verdigris-500 hover:underline">
                            {{ $activity->community->name }}
                        </a>
                    @else
                        {{ $activity->organizer ?? 'Pemerintah Kalurahan' }}
                    @endif
                </span>
            </div>
            
            <div class="flex items-center justify-between">
                <div class="flex items-center text-sm text-charcoal-blue-400">
                    <svg class="w-4 h-4 mr-1 text-charcoal-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="truncate max-w-[120px]">{{ $activity->location }}</span>
                </div>
                <a href="{{ route('activities.show', $activity) }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-md bg-verdigris-600 text-white text-sm font-semibold hover:bg-verdigris-700 shadow-sm transition">
                    <span>Lihat Detail</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M13.172 12l-4.95-4.95 1.414-1.414L16 12l-6.364 6.364-1.414-1.414z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
