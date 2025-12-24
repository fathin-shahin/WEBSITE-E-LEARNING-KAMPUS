@extends('layouts.admin')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Tambah Mata Kuliah Baru</h2>
            </div>

            <form action="{{ route('mata-kuliah.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode MK -->
                    <div>
                        <label for="kode_mk" class="block text-sm font-medium text-gray-700">Kode MK <span class="text-red-600">*</span></label>
                        <input type="text" name="kode_mk" id="kode_mk" value="{{ old('kode_mk') }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('kode_mk') border-red-500 @enderror">
                        @error('kode_mk')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama MK -->
                    <div>
                        <label for="nama_mk" class="block text-sm font-medium text-gray-700">Nama Mata Kuliah <span class="text-red-600">*</span></label>
                        <input type="text" name="nama_mk" id="nama_mk" value="{{ old('nama_mk') }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('nama_mk') border-red-500 @enderror">
                        @error('nama_mk')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- SKS -->
                    <div>
                        <label for="sks" class="block text-sm font-medium text-gray-700">SKS <span class="text-red-600">*</span></label>
                        <input type="number" name="sks" id="sks" value="{{ old('sks') }}" min="1" max="6" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('sks') border-red-500 @enderror">
                        @error('sks')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Semester -->
                    <div>
                        <label for="semester" class="block text-sm font-medium text-gray-700">Semester <span class="text-red-600">*</span></label>
                        <input type="number" name="semester" id="semester" value="{{ old('semester') }}" min="1" max="14" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('semester') border-red-500 @enderror">
                        @error('semester')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fakultas -->
                    <div>
                        <label for="fakultas" class="block text-sm font-medium text-gray-700">Fakultas <span class="text-red-600">*</span></label>
                        <select name="fakultas" id="fakultas" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('fakultas') border-red-500 @enderror">
                            <option value="">Pilih Fakultas</option>
                            @foreach($fakultas as $f)
                                <option value="{{ $f->nama }}" data-id="{{ $f->id }}" {{ old('fakultas') == $f->nama ? 'selected' : '' }}>{{ $f->nama }}</option>
                            @endforeach
                        </select>
                        @error('fakultas')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Program Studi -->
                    <div>
                        <label for="program_studi" class="block text-sm font-medium text-gray-700">Program Studi <span class="text-red-600">*</span></label>
                        <select name="program_studi" id="program_studi" required disabled
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('program_studi') border-red-500 @enderror bg-gray-50">
                            <option value="">Pilih Fakultas Terlebih Dahulu</option>
                        </select>
                        @error('program_studi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis -->
                    <div>
                        <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis <span class="text-red-600">*</span></label>
                        <select name="jenis" id="jenis" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('jenis') border-red-500 @enderror">
                            <option value="">Pilih Jenis</option>
                            <option value="wajib" {{ old('jenis') === 'wajib' ? 'selected' : '' }}>Wajib</option>
                            <option value="pilihan" {{ old('jenis') === 'pilihan' ? 'selected' : '' }}>Pilihan</option>
                        </select>
                        @error('jenis')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('mata-kuliah.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm font-medium">
                        Batal
                    </a>
                    <button type="submit" class="text-white px-4 py-2 rounded-md text-sm font-medium hover:opacity-90 transition-opacity" style="background-color: rgb(253, 121, 121);">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fakultasSelect = document.getElementById('fakultas');
        const prodiSelect = document.getElementById('program_studi');
        const allProdis = @json(\App\Models\ProgramStudi::all());
        const oldProdi = "{{ old('program_studi') }}";

        // Initial check if old values exist
        if (fakultasSelect.value) {
            const selectedOption = fakultasSelect.options[fakultasSelect.selectedIndex];
            const fakultasId = selectedOption.getAttribute('data-id');
            populateProdi(fakultasId, oldProdi);
        }

        fakultasSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const fakultasId = selectedOption.getAttribute('data-id');
            
            if (fakultasId) {
                populateProdi(fakultasId);
            } else {
                resetProdi();
            }
        });

        function populateProdi(fakultasId, selectedProdiName = null) {
            // Filter prodis based on fakultas_id
            const filteredProdis = allProdis.filter(prodi => prodi.fakultas_id == fakultasId);
            
            prodiSelect.innerHTML = '<option value="">Pilih Program Studi</option>';
            prodiSelect.disabled = false;
            prodiSelect.classList.remove('bg-gray-50');

            if (filteredProdis.length > 0) {
                filteredProdis.forEach(prodi => {
                    const option = document.createElement('option');
                    option.value = prodi.nama; // Storing Name as per DB schema
                    option.textContent = prodi.nama;
                    if (selectedProdiName && prodi.nama === selectedProdiName) {
                        option.selected = true;
                    }
                    prodiSelect.appendChild(option);
                });
            } else {
                prodiSelect.innerHTML = '<option value="">Tidak ada program studi</option>';
            }
        }

        function resetProdi() {
            prodiSelect.innerHTML = '<option value="">Pilih Fakultas Terlebih Dahulu</option>';
            prodiSelect.disabled = true;
            prodiSelect.classList.add('bg-gray-50');
        }
    });
</script>
@endpush
@endsection
