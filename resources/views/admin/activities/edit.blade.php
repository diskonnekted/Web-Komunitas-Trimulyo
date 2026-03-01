<x-admin-layout>
    <x-slot name="header">
        Ubah Kegiatan: {{ $activity->title }}
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-charcoal-blue-800">Detail Kegiatan</h3>
            </div>
            
            <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $activity->title) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal & Waktu</label>
                        <input type="datetime-local" name="date" id="date" value="{{ old('date', $activity->date->format('Y-m-d\TH:i')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                        @error('date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $activity->location) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                        @error('location')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="category" id="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                            <option value="">Pilih Kategori</option>
                            <option value="KEGIATAN" {{ old('category', $activity->category) == 'KEGIATAN' ? 'selected' : '' }}>KEGIATAN</option>
                            <option value="RAPAT" {{ old('category', $activity->category) == 'RAPAT' ? 'selected' : '' }}>RAPAT</option>
                            <option value="SOSIALISASI" {{ old('category', $activity->category) == 'SOSIALISASI' ? 'selected' : '' }}>SOSIALISASI</option>
                            <option value="PELATIHAN" {{ old('category', $activity->category) == 'PELATIHAN' ? 'selected' : '' }}>PELATIHAN</option>
                            <option value="LAINNYA" {{ old('category', $activity->category) == 'LAINNYA' ? 'selected' : '' }}>LAINNYA</option>
                        </select>
                        @error('category')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="organizer" class="block text-sm font-medium text-gray-700 mb-1">Penyelenggara (Opsional)</label>
                        <input type="text" name="organizer" id="organizer" value="{{ old('organizer', $activity->organizer) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        @error('organizer')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                @if(auth()->user()->isSuperAdmin())
                <div class="mb-4">
                    <label for="community_id" class="block text-sm font-medium text-gray-700 mb-1">Komunitas (Opsional)</label>
                    <select name="community_id" id="community_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        <option value="">Tanpa (Kegiatan Umum)</option>
                        @foreach($communities as $community)
                            <option value="{{ $community->id }}" {{ old('community_id', $activity->community_id) == $community->id ? 'selected' : '' }}>{{ $community->name }}</option>
                        @endforeach
                    </select>
                    @error('community_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @endif
                <div class="mb-4">
                    <div class="text-sm font-semibold text-charcoal-blue-700 mb-2">Narasumber</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="speaker_name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" name="speaker_name" id="speaker_name" value="{{ old('speaker_name', $activity->speaker_name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Nama narasumber">
                            @error('speaker_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="speaker_institution" class="block text-sm font-medium text-gray-700 mb-1">Institusi</label>
                            <input type="text" name="speaker_institution" id="speaker_institution" value="{{ old('speaker_institution', $activity->speaker_institution) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Asal institusi">
                            @error('speaker_institution')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="speaker_expertise" class="block text-sm font-medium text-gray-700 mb-1">Kompetensi</label>
                            <input type="text" name="speaker_expertise" id="speaker_expertise" value="{{ old('speaker_expertise', $activity->speaker_expertise) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Keahlian utama">
                            @error('speaker_expertise')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>


                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Kegiatan (Peta)</label>
                    <div id="map" class="w-full h-64 rounded-md border border-gray-300 relative z-10"></div>
                    <p class="text-xs text-gray-500 mt-1">Klik pada peta untuk menetapkan marker lokasi kegiatan.</p>
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $activity->latitude) }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $activity->longitude) }}">
                </div>

                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (WYSIWYG)</label>
                    <input id="description" type="hidden" name="description" value="{{ old('description', $activity->description) }}">
                    <trix-editor input="description" class="trix-content min-h-[240px] rounded-md border-gray-300"></trix-editor>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="participants" class="block text-sm font-medium text-gray-700 mb-1">Partisipan (Opsional)</label>
                    <textarea name="participants" id="participants" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Daftar atau deskripsikan partisipan">{{ old('participants', $activity->participants) }}</textarea>
                    @error('participants')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                

                <div class="mb-4">
                    <label for="committee" class="block text-sm font-medium text-gray-700 mb-1">Panitia (Opsional)</label>
                    <textarea name="committee" id="committee" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Daftar atau deskripsikan panitia">{{ old('committee', $activity->committee) }}</textarea>
                    @error('committee')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="output_description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Output (Opsional)</label>
                    <textarea name="output_description" id="output_description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Jelaskan hasil/output kegiatan">{{ old('output_description', $activity->output_description) }}</textarea>
                    @error('output_description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="participant_rules" class="block text-sm font-medium text-gray-700 mb-1">Aturan untuk Peserta (Optional)</label>
                    <textarea name="participant_rules" id="participant_rules" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Contoh: Wajib registrasi untuk menghitung jumlah peralatan pelatihan.">{{ old('participant_rules', $activity->participant_rules) }}</textarea>
                    @error('participant_rules')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="required_equipment" class="block text-sm font-medium text-gray-700 mb-1">Peralatan yang Harus Dibawa (Optional)</label>
                    <textarea name="required_equipment" id="required_equipment" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Contoh: Laptop, charger, colokan T, kabel USB data.">{{ old('required_equipment', $activity->required_equipment) }}</textarea>
                    @error('required_equipment')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar Utama (Opsional)</label>
                    @if($activity->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $activity->image) }}" alt="Current Image" class="h-20 w-20 object-cover rounded-md">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="gallery_images" class="block text-sm font-medium text-gray-700 mb-1">Gambar Galeri (Opsional - Banyak)</label>
                    @if($activity->galleries->count() > 0)
                        <div class="flex gap-2 mb-2 flex-wrap">
                            @foreach($activity->galleries as $gallery)
                                <img src="{{ asset('storage/' . $gallery->image) }}" alt="Gallery Image" class="h-20 w-20 object-cover rounded-md border border-gray-200">
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="gallery_images[]" id="gallery_images" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                    @error('gallery_images.*')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.activities.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2 hover:bg-gray-300 transition duration-150 ease-in-out">Batal</a>
                    <button type="submit" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="max-w-3xl mx-auto mt-6">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-charcoal-blue-800">Pendaftaran Peserta (Manual)</h3>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-600">Tambahkan peserta tanpa login</span>
                    <span class="text-xs text-gray-500">Terdaftar: {{ $activity->registrations()->count() }}</span>
                </div>
                <form action="{{ route('admin.activities.registrations.store', $activity) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Lengkap" class="rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    <input type="email" name="email" placeholder="Email" class="rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    <button type="submit" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition">Tambah Peserta</button>
                </form>
                @if($activity->registrations && $activity->registrations->count() > 0)
                    <div class="mt-4">
                        <div class="text-xs text-gray-500 mb-1">Daftar Peserta Terbaru</div>
                        <ul class="divide-y divide-gray-100">
                            @foreach($activity->registrations()->with('user')->latest()->take(5)->get() as $reg)
                                <li class="py-2 text-sm text-charcoal-blue-700">
                                    {{ $reg->user?->name ?? '-' }} <span class="text-gray-500">({{ $reg->user?->email ?? '-' }})</span>
                                </li>
                            @endforeach
                        </ul>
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
            // Default center (Trimulyo)
            var defaultLat = -7.730;
            var defaultLng = 110.344;
            
            var map = L.map('map').setView([defaultLat, defaultLng], 14);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            var marker;
            var trimulyoLayer;

            // Fetch GeoJSON to restrict map
            fetch("{{ asset('maps/kelurahan.geojson') }}")
                .then(response => response.json())
                .then(data => {
                    const trimulyoFeatures = data.features.filter(feature => 
                        feature.properties.nm_kelurahan === 'Trimulyo'
                    );

                    const trimulyoGeoJSON = {
                        type: "FeatureCollection",
                        features: trimulyoFeatures
                    };

                    if (trimulyoFeatures.length > 0) {
                        // Add Trimulyo polygon
                        trimulyoLayer = L.geoJSON(trimulyoGeoJSON, {
                            style: {
                                color: "#0284c7",
                                weight: 2,
                                opacity: 1,
                                fillOpacity: 0.1
                            }
                        }).addTo(map);

                        // Fit bounds and set max bounds
                        var bounds = trimulyoLayer.getBounds();
                        if (!marker) {
                            map.fitBounds(bounds);
                        }
                        // Relax bounds to avoid blocking clicks
                        // map.setMaxBounds(bounds.pad(0.1));
                        map.setMinZoom(13);
                    }
                });

            // Check for existing values or old input
            var existingLat = document.getElementById('latitude').value;
            var existingLng = document.getElementById('longitude').value;

            if (existingLat && existingLng) {
                marker = L.marker([existingLat, existingLng]).addTo(map);
                map.setView([existingLat, existingLng], 15);
            }

            map.on('click', function(e) {
                var lat = e.latlng.lat;
                var lng = e.latlng.lng;

                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng).addTo(map);
                }

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
            });

            setTimeout(function(){ map.invalidateSize(); }, 300);
        });
    </script>
    <!-- Trix Editor CSS & JS -->
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <style>
        .trix-button-group--file-tools { display: none !important; }
        trix-editor { background-color: #fff; }
    </style>
</x-admin-layout>
