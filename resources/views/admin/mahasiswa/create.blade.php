@extends('layouts.admin')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center mb-6">
            <a href="{{ route('mahasiswa.index') }}" class="mr-4 text-gray-500 hover:text-gray-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Mahasiswa Baru</h2>
        </div>

        @if($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Terdapat beberapa kesalahan:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Account Information -->
            <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6">
                <div class="md:grid md:grid-cols-3 md:gap-6">
                    <div class="md:col-span-1">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Informasi Akun</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Informasi untuk login pengguna.
                        </p>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-4">
                                <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <label for="email" class="block text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="password" class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                                <input type="password" name="password" id="password" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password <span class="text-red-500">*</span></label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6">
                                <label for="avatar" class="block text-sm font-medium text-gray-700">Foto Profil</label>
                                <div class="mt-1 flex items-center">
                                    <div id="avatar-preview-wrapper" class="flex-shrink-0 h-12 w-12 mr-5">
                                        <span class="inline-block h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                            <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <input type="file" name="avatar" id="avatar" onchange="validateFileSize(this)" class="bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                </div>
                                <p class="mt-1 text-xs text-gray-500">JPG, PNG, GIF max 2MB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Profile -->
            <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6">
                <div class="md:grid md:grid-cols-3 md:gap-6">
                    <div class="md:col-span-1">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Data Akademik</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Detail data kemahasiswaan.
                        </p>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-3">
                                <label for="nim" class="block text-sm font-medium text-gray-700">NIM <span class="text-red-500">*</span></label>
                                <input type="text" name="nim" id="nim" value="{{ old('nim') }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="angkatan" class="block text-sm font-medium text-gray-700">Angkatan <span class="text-red-500">*</span></label>
                                <input type="number" name="angkatan" id="angkatan" value="{{ old('angkatan') }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="fakultas_id" class="block text-sm font-medium text-gray-700">Fakultas <span class="text-red-500">*</span></label>
                                <select name="fakultas_id" id="fakultas_id" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Pilih Fakultas</option>
                                    @foreach($fakultas as $f)
                                        <option value="{{ $f->id }}" {{ old('fakultas_id') == $f->id ? 'selected' : '' }}>{{ $f->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="program_studi_id" class="block text-sm font-medium text-gray-700">Program Studi <span class="text-red-500">*</span></label>
                                <select name="program_studi_id" id="program_studi_id" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" disabled>
                                    <option value="">Pilih Fakultas Terlebih Dahulu</option>
                                </select>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="status" class="block text-sm font-medium text-gray-700">Status Mahasiswa <span class="text-red-500">*</span></label>
                                <select name="status" id="status" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Cuti" {{ old('status') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                    <option value="Lulus" {{ old('status') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option value="Non-Aktif" {{ old('status') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                    <option value="Drop Out" {{ old('status') == 'Drop Out' ? 'selected' : '' }}>Drop Out</option>
                                </select>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="tanggal_masuk" class="block text-sm font-medium text-gray-700">Tanggal Masuk <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_masuk" id="tanggal_masuk" value="{{ old('tanggal_masuk') }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <label for="dosen_wali_id" class="block text-sm font-medium text-gray-700">Dosen Wali</label>
                                <select name="dosen_wali_id" id="dosen_wali_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">-- Pilih Dosen Wali --</option>
                                    @foreach($dosen as $d)
                                        <option value="{{ $d->id }}" {{ old('dosen_wali_id') == $d->id ? 'selected' : '' }}>
                                            {{ $d->user->name }} ({{ $d->nidn }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Info -->
             <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6">
                <div class="md:grid md:grid-cols-3 md:gap-6">
                    <div class="md:col-span-1">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Data Pribadi</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Informasi pribadi mahasiswa.
                        </p>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-3">
                                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="jenis_kelamin" id="jenis_kelamin" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="tempat_lahir" class="block text-sm font-medium text-gray-700">Tempat Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal Lahir <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="telepon_orang_tua" class="block text-sm font-medium text-gray-700">No. Telepon Orang Tua</label>
                                <input type="text" name="telepon_orang_tua" id="telepon_orang_tua" value="{{ old('telepon_orang_tua') }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <!-- Alamat -->
                            <div class="col-span-6">
                                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea name="alamat" id="alamat" rows="3" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">{{ old('alamat') }}</textarea>
                            </div>

                            <!-- Upload Ijazah -->
                            <div class="col-span-6">
                                <label for="file_ijazah" class="block text-sm font-medium text-gray-700">Upload Ijazah</label>
                                <input type="file" name="file_ijazah" id="file_ijazah" class="mt-1 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" accept=".pdf,.jpg,.jpeg,.png">
                                <p class="mt-1 text-xs text-gray-500">Format: PDF, JPG, JPEG, PNG. Maks: 2MB.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('mahasiswa.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                    Batal
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Simpan Mahasiswa
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function validateFileSize(input) {
        if (input.files && input.files[0]) {
            const maxSize = 2 * 1024 * 1024; // 2MB
            if (input.files[0].size > maxSize) {
                alert('Ukuran file tidak boleh lebih dari 2MB.');
                input.value = ''; // Clear input
            } else {
                previewAvatar(input);
            }
        }
    }

    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const wrapper = document.getElementById('avatar-preview-wrapper');
                // Replace content with img tag
                wrapper.innerHTML = `<img src="${e.target.result}" class="h-12 w-12 rounded-full object-cover">`;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const fakultasSelect = document.getElementById('fakultas_id');
        const prodiSelect = document.getElementById('program_studi_id');
        const oldProdiId = "{{ old('program_studi_id') }}"; // Should be empty/null initially

        // On load check if fakultas is selected (e.g. from old input)
        if (fakultasSelect.value) {
            fetchPrograms(fakultasSelect.value, oldProdiId);
        }

        fakultasSelect.addEventListener('change', function() {
            const fakultasId = this.value;
            prodiSelect.innerHTML = '<option value="">Loading...</option>';
            prodiSelect.disabled = true;

            if (fakultasId) {
                fetchPrograms(fakultasId);
            } else {
                prodiSelect.innerHTML = '<option value="">Pilih Fakultas Terlebih Dahulu</option>';
            }
        });

        function fetchPrograms(fakultasId, selectedId = null) {
            prodiSelect.disabled = false;
            prodiSelect.innerHTML = '<option value="">Pilih Program Studi</option>';
            
            // Pass PHP array to JS
            const allProdis = @json(\App\Models\ProgramStudi::all());
            
            const filteredProdis = allProdis.filter(prodi => prodi.fakultas_id == fakultasId);
            
            filteredProdis.forEach(prodi => {
                const option = document.createElement('option');
                option.value = prodi.id;
                option.textContent = prodi.nama;
                if (selectedId && prodi.id == selectedId) {
                    option.selected = true;
                }
                prodiSelect.appendChild(option);
            });

             if (filteredProdis.length === 0) {
                 prodiSelect.innerHTML = '<option value="">Tidak ada program studi</option>';
             }
        }
    });
</script>
@endpush
@endsection
