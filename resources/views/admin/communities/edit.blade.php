<x-admin-layout>
    <x-slot name="header">
        Edit Community: {{ $community->name }}
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-charcoal-blue-800">Community Details</h3>
            </div>
            
            <form action="{{ route('admin.communities.update', $community) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $community->name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" id="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $community->category) === $cat ? 'selected' : '' }}>{{ str_replace('_',' ', $cat) }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="contact_user_id" class="block text-sm font-medium text-gray-700 mb-1">Penanggung Jawab (Pilih Anggota)</label>
                    <select name="contact_user_id" id="contact_user_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        <option value="">— Pilih Anggota —</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ (string)old('contact_user_id', $community->contact_user_id) === (string)$member->id ? 'selected' : '' }}>
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="contact" id="contact_hidden" value="{{ old('contact', $community->contact) }}">
                    @error('contact_user_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $community->contact_phone) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Contoh: 0812-XXXX-XXXX">
                    @error('contact_phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <input id="description" type="hidden" name="description" value="{{ old('description', $community->description) }}">
                    <trix-editor input="description" class="trix-content min-h-[240px] rounded-md border border-gray-300 bg-white"></trix-editor>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="gallery_images" class="block text-sm font-medium text-gray-700 mb-2">Community Gallery (Optional - Multiple)</label>
                    @if($community->galleries && $community->galleries->count() > 0)
                        <div class="flex gap-3 flex-wrap mb-3">
                            @foreach($community->galleries as $gallery)
                                <div class="relative group">
                                    @php
                                        $src = filter_var($gallery->image, FILTER_VALIDATE_URL) ? $gallery->image : asset('storage/' . ltrim($gallery->image, '/'));
                                    @endphp
                                    <img src="{{ $src }}" alt="Gallery Image" class="h-20 w-20 object-cover rounded-md border border-gray-200">
                                    <button type="button"
                                            data-url="{{ route('admin.communities.galleries.destroy', [$community, $gallery]) }}"
                                            class="btn-delete-gallery hidden group-hover:block absolute -top-2 -right-2 bg-red-600 text-white rounded-full w-6 h-6 text-[10px] leading-6 text-center shadow"
                                            aria-label="Hapus foto">
                                        ×
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="gallery_images[]" id="gallery_images" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                    @error('gallery_images.*')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penghargaan Komunitas</label>
                    @if($community->awards && $community->awards->count() > 0)
                        <div class="space-y-3 mb-4">
                            @foreach($community->awards as $award)
                                <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-md p-3">
                                    <div class="flex items-center gap-3">
                                        @if($award->image)
                                            @php
                                                $awardSrc = filter_var($award->image, FILTER_VALIDATE_URL) ? $award->image : asset('storage/' . ltrim($award->image, '/'));
                                            @endphp
                                            <img src="{{ $awardSrc }}" alt="{{ $award->name }}" class="h-12 w-12 rounded object-cover border border-gray-200">
                                        @endif
                                        <div>
                                            <div class="text-sm font-semibold text-charcoal-blue-700">{{ $award->name }} <span class="text-xs text-gray-500">({{ $award->year }})</span></div>
                                            @if($award->description)
                                                <div class="text-xs text-gray-500 line-clamp-2">{{ $award->description }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <button type="button"
                                            data-url="{{ route('admin.communities.awards.destroy', [$community, $award]) }}"
                                            class="btn-delete-award text-xs px-2 py-1 rounded bg-red-600 text-white hover:bg-red-700">
                                        Hapus
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                        <div>
                            <label for="award_name" class="block text-xs font-medium text-gray-600 mb-1">Nama Penghargaan</label>
                            <input type="text" name="award_name" id="award_name" value="{{ old('award_name') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Contoh: Juara 1 Lomba Inovasi Desa">
                            @error('award_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="award_year" class="block text-xs font-medium text-gray-600 mb-1">Tahun</label>
                            <input type="text" name="award_year" id="award_year" value="{{ old('award_year') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="{{ now()->year }}">
                            @error('award_year')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="award_image" class="block text-xs font-medium text-gray-600 mb-1">Foto Penghargaan</label>
                            <input type="file" name="award_image" id="award_image" class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                            @error('award_image')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label for="award_description" class="block text-xs font-medium text-gray-600 mb-1">Deskripsi Singkat</label>
                        <textarea name="award_description" id="award_description" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" placeholder="Contoh: Penghargaan atas inovasi penggunaan sensor tanah dalam program smart irrigation.">{{ old('award_description') }}</textarea>
                        @error('award_description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-gray-400 mt-1">Isi bagian ini hanya jika ingin menambahkan penghargaan baru. Biarkan kosong jika tidak ada perubahan.</p>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Image (Optional)</label>
                    @if($community->image)
                        <div class="mb-2 flex items-center gap-3">
                            @if(filter_var($community->image, FILTER_VALIDATE_URL))
                                <img src="{{ $community->image }}" alt="Current Image" class="h-20 w-20 object-cover rounded-md">
                            @else
                                <img src="{{ asset('storage/' . $community->image) }}" alt="Current Image" class="h-20 w-20 object-cover rounded-md">
                            @endif
                            <button type="button"
                                    data-url="{{ route('admin.communities.image.destroy', $community) }}"
                                    class="btn-delete-community-image px-3 py-1.5 rounded-md bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                                Hapus Gambar
                            </button>
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.communities.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2 hover:bg-gray-300 transition duration-150 ease-in-out">Cancel</a>
                    <button type="submit" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">Update Community</button>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <style>
        .trix-button-group--file-tools { display: none !important; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const contactSelect = document.getElementById('contact_user_id');
            const contactHidden = document.getElementById('contact_hidden');
            if (contactSelect && contactHidden) {
                const syncContact = () => {
                    const opt = contactSelect.options[contactSelect.selectedIndex];
                    contactHidden.value = opt && opt.value ? opt.text : contactHidden.value;
                };
                contactSelect.addEventListener('change', syncContact);
            }
            function handleDelete(url, onSuccess) {
                if (!confirm('Hapus item ini?')) return;
                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'text/html,application/json'
                    }
                }).then(res => {
                    if (res.ok) { return res.text(); }
                    throw new Error('Gagal menghapus');
                }).then(() => {
                    onSuccess?.();
                }).catch(() => {
                    alert('Terjadi kesalahan saat menghapus.');
                });
            }
            document.querySelectorAll('.btn-delete-gallery').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const url = this.getAttribute('data-url');
                    const container = this.closest('.relative');
                    handleDelete(url, () => {
                        container?.remove();
                    });
                });
            });
            document.querySelectorAll('.btn-delete-community-image').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const url = this.getAttribute('data-url');
                    handleDelete(url, () => {
                        // Remove preview and button, leave file input as-is
                        const wrapper = this.closest('.mb-2');
                        if (wrapper) wrapper.remove();
                    });
                });
            });
            document.querySelectorAll('.btn-delete-award').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const url = this.getAttribute('data-url');
                    const row = this.closest('.flex');
                    handleDelete(url, () => {
                        row?.remove();
                    });
                });
            });
        });
    </script>
</x-admin-layout>
