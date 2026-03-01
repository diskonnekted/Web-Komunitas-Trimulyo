<x-app-layout>
    <div class="py-12 bg-verdigris-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-charcoal-blue-900 sm:text-4xl">
                    Galeri Kegiatan
                </h2>
                <p class="mt-4 max-w-2xl text-xl text-charcoal-blue-600 mx-auto">
                    Dokumentasi visual dari berbagai kegiatan dan momen berharga komunitas.
                </p>
            </div>

            @if(empty($activities) || $activities->isEmpty())
                <div class="text-center py-12">
                    <p class="text-charcoal-blue-500 text-lg">Belum ada foto di galeri saat ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($activities as $activity)
                        <a href="{{ route('activities.show', $activity) }}" class="group relative bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                            <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200">
                                <img src="{{ $activity->featured_image }}" 
                                     alt="{{ $activity->title }}" 
                                     class="w-full h-64 object-cover object-center group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-charcoal-blue-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                <h3 class="text-lg font-bold text-white drop-shadow-md truncate">{{ $activity->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
