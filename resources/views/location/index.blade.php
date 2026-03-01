@extends('layouts.app')

@section('content')
    <div class="bg-tuscan-sun-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-3xl font-bold text-charcoal-blue-900 sm:text-4xl font-heading">
                    Peta Lokasi Kegiatan
                </h1>
                <p class="mt-4 text-lg text-charcoal-blue-600">
                    Komunitas/ kader dan Pegiat Kalurahan Trimulyo
                </p>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Map Section (Takes 2 columns) -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-md overflow-hidden border border-verdigris-100 relative">
                    <div id="map-loading" class="absolute inset-0 flex items-center justify-center bg-gray-100 z-10">
                        <span class="text-gray-500">Memuat peta...</span>
                    </div>
                    <div id="map-error" class="hidden absolute inset-0 flex items-center justify-center bg-red-50 z-10">
                        <span class="text-red-500 px-4 text-center">Gagal memuat peta. Silakan muat ulang halaman.</span>
                    </div>
                    <div id="map" class="w-full h-[600px] z-0" style="height: 600px; min-height: 600px;"></div>
                </div>

                <!-- Info Section -->
                <div class="bg-white rounded-xl shadow-md p-6 border border-verdigris-100 h-fit">
                    <h2 class="text-xl font-bold text-charcoal-blue-800 mb-4 border-b border-verdigris-200 pb-2">
                        Informasi Wilayah
                    </h2>
                    <div class="space-y-4 text-charcoal-blue-600">
                        <div>
                            <h3 class="font-semibold text-verdigris-700">Kalurahan</h3>
                            <p>Trimulyo</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-verdigris-700">Kapanewon</h3>
                            <p>Sleman</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-verdigris-700">Kabupaten</h3>
                            <p>Sleman</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-verdigris-700">Provinsi</h3>
                            <p>Daerah Istimewa Yogyakarta</p>
                        </div>
                        
                        <div class="pt-4 mt-4 border-t border-verdigris-200">
                            <h3 class="font-semibold text-verdigris-700 mb-2">Legenda</h3>
                            <div class="flex items-center space-x-2 mb-2">
                                <div class="w-4 h-4 bg-blue-400 opacity-50 border border-blue-600"></div>
                                <span class="text-sm">Wilayah Trimulyo</span>
                            </div>
                            <div class="flex items-center space-x-2 mb-2">
                                <div class="w-4 h-4 border-2 border-gray-400 border-dashed bg-transparent"></div>
                                <span class="text-sm">Batas Kelurahan Lain</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <img src="https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png" class="w-3 h-5" alt="Marker">
                                <span class="text-sm">Lokasi Kegiatan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activities List Section -->
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-charcoal-blue-900 mb-6 border-l-4 border-verdigris-500 pl-4">
                    Lokasi Kegiatan Terkini
                </h2>
                
                @if($activities->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($activities as $activity)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition group">
                            <div class="p-5">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full bg-verdigris-100 text-verdigris-800">
                                        {{ $activity->category }}
                                    </span>
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $activity->date->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="font-bold text-lg text-charcoal-blue-900 mb-2 group-hover:text-verdigris-600 transition">{{ $activity->title }}</h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($activity->description, 100) }}</p>
                                <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ Str::limit($activity->location, 20) }}
                                    </span>
                                    <a href="{{ route('activities.show', $activity) }}" class="text-verdigris-600 hover:text-verdigris-800 text-sm font-medium flex items-center">
                                        Detail <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @else
                <div class="bg-white rounded-lg p-8 text-center shadow-sm border border-gray-100">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <p class="text-gray-500 text-lg">Belum ada kegiatan yang ditandai di peta.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map
            var map = L.map('map').setView([-7.689, 110.344], 13);

            // Add OpenStreetMap tile layer
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            // Fetch GeoJSON
            fetch("{{ asset('maps/kelurahan.geojson') }}")
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Hide loading
                    document.getElementById('map-loading').style.display = 'none';

                    // Add Activity Markers
                    var activities = @json($activities);
                    activities.forEach(function(activity) {
                        if (activity.latitude && activity.longitude) {
                            var marker = L.marker([activity.latitude, activity.longitude]).addTo(map);
                            
                            var date = new Date(activity.date);
                            var formattedDate = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                            
                            var popupContent = `
                                <div class="min-w-[200px]">
                                    <h3 class="font-bold text-sm text-charcoal-blue-900 mb-1">${activity.title}</h3>
                                    <p class="text-xs text-gray-500 mb-2">${formattedDate}</p>
                                    <p class="text-xs text-gray-700 mb-2">${activity.location}</p>
                                    <a href="/activities/${activity.id}" class="text-verdigris-600 hover:text-verdigris-800 text-xs font-medium block mt-1">Lihat Detail &rarr;</a>
                                </div>
                            `;
                            
                            marker.bindPopup(popupContent);
                        }
                    });

                    // Filter for Trimulyo
                    const trimulyoFeatures = data.features.filter(feature => 
                        feature.properties.nm_kelurahan === 'Trimulyo'
                    );

                    console.log('Trimulyo features found:', trimulyoFeatures.length);

                    // Create a feature collection for Trimulyo
                    const trimulyoGeoJSON = {
                        type: "FeatureCollection",
                        features: trimulyoFeatures
                    };

                    if (trimulyoFeatures.length > 0) {
                        // Add Trimulyo polygon
                        const geoJsonLayer = L.geoJSON(trimulyoGeoJSON, {
                            style: function(feature) {
                                return {
                                    color: "#0284c7", // Blue-600
                                    weight: 2,
                                    opacity: 1,
                                    fillColor: "#38bdf8", // Blue-400
                                    fillOpacity: 0.3
                                };
                            },
                            onEachFeature: function(feature, layer) {
                                layer.bindPopup("<strong>" + feature.properties.nm_kelurahan + "</strong>");
                            }
                        }).addTo(map);

                        // Fit bounds to Trimulyo
                        map.fitBounds(geoJsonLayer.getBounds());
                    } else {
                        console.error('Wilayah Trimulyo tidak ditemukan dalam GeoJSON');
                        // Fallback: Show all Sleman but highlight nothing specific or show error
                        // Still load the full map so user sees something
                        L.geoJSON(data, {
                             style: {
                                color: "#9ca3af",
                                weight: 1,
                                opacity: 0.6,
                                fillOpacity: 0,
                                dashArray: '5, 5'
                            }
                        }).addTo(map);
                    }
                    
                    // Add other kelurahan for context (if Trimulyo found, we add others too)
                    if (trimulyoFeatures.length > 0) {
                        L.geoJSON(data, {
                            filter: function(feature) {
                                return feature.properties.nm_kelurahan !== 'Trimulyo';
                            },
                            style: {
                                color: "#9ca3af",
                                weight: 1,
                                opacity: 0.6,
                                fillOpacity: 0,
                                dashArray: '5, 5'
                            },
                            onEachFeature: function(feature, layer) {
                                layer.bindPopup(feature.properties.nm_kelurahan);
                            }
                        }).addTo(map);
                    }
                })
                .catch(error => {
                    console.error('Error loading GeoJSON:', error);
                    document.getElementById('map-loading').style.display = 'none';
                    document.getElementById('map-error').classList.remove('hidden');
                });
        });
    </script>
@endsection
