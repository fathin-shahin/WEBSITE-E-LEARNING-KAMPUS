@extends('layouts.admin')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center mb-6">
            <a href="{{ route('mahasiswa.index') }}" class="mr-4 text-gray-500 hover:text-gray-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h2 class="text-2xl font-bold text-gray-900">Edit Data Mahasiswa: {{ $mahasiswa->user->name }}</h2>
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

        @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Tabs -->
        <div class="mb-6 border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button onclick="switchTab('profil')" id="tab-profil" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-indigo-500 text-indigo-600">
                    Profil Mahasiswa
                </button>
                <button onclick="switchTab('kesehatan')" id="tab-kesehatan" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Riwayat Kesehatan
                </button>
                <button onclick="switchTab('akademik')" id="tab-akademik" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Riwayat Akademik (IPK)
                </button>
            </nav>
        </div>

        <!-- Tab Content: Profil -->
        <div id="content-profil" class="tab-content">
            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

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
                                    <input type="text" name="name" id="name" value="{{ old('name', $mahasiswa->user->name) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-4">
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                                    <input type="email" name="email" id="email" value="{{ old('email', $mahasiswa->user->email) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="password" class="block text-sm font-medium text-gray-700">Password Baru (Opsional)</label>
                                    <input type="password" name="password" id="password" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6">
                                    <label for="avatar" class="block text-sm font-medium text-gray-700">Foto Profil</label>
                                    <div class="mt-1 flex items-center">
                                        <div id="avatar-preview-wrapper" class="flex-shrink-0 h-12 w-12 mr-5">
                                            @if($mahasiswa->user->avatar)
                                                <img class="h-12 w-12 rounded-full object-cover" src="{{ asset('storage/' . $mahasiswa->user->avatar) }}" alt="Avatar">
                                            @else
                                                <span class="inline-block h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                                    <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>
                                        <input type="file" name="avatar" id="avatar" onchange="validateFileSize(this)" class="bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah foto. (JPG, PNG, GIF max 2MB)</p>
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
                                    <input type="text" name="nim" id="nim" value="{{ old('nim', $mahasiswa->nim) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="angkatan" class="block text-sm font-medium text-gray-700">Angkatan <span class="text-red-500">*</span></label>
                                    <input type="number" name="angkatan" id="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="fakultas_id" class="block text-sm font-medium text-gray-700">Fakultas <span class="text-red-500">*</span></label>
                                    <select name="fakultas_id" id="fakultas_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">Pilih Fakultas</option>
                                        @foreach($fakultas as $f)
                                            <option value="{{ $f->id }}" {{ old('fakultas_id', $mahasiswa->fakultas_id) == $f->id ? 'selected' : '' }}>{{ $f->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="program_studi_id" class="block text-sm font-medium text-gray-700">Program Studi <span class="text-red-500">*</span></label>
                                    <select name="program_studi_id" id="program_studi_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">Pilih Program Studi</option>
                                        @foreach($programStudi as $p)
                                             <option value="{{ $p->id }}" {{ old('program_studi_id', $mahasiswa->program_studi_id) == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="status" class="block text-sm font-medium text-gray-700">Status Mahasiswa <span class="text-red-500">*</span></label>
                                    <select name="status" id="status" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="Aktif" {{ old('status', $mahasiswa->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="Cuti" {{ old('status', $mahasiswa->status) == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                        <option value="Lulus" {{ old('status', $mahasiswa->status) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                        <option value="Non-Aktif" {{ old('status', $mahasiswa->status) == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                        <option value="Drop Out" {{ old('status', $mahasiswa->status) == 'Drop Out' ? 'selected' : '' }}>Drop Out</option>
                                    </select>
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="tanggal_masuk" class="block text-sm font-medium text-gray-700">Tanggal Masuk <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_masuk" id="tanggal_masuk" value="{{ old('tanggal_masuk', $mahasiswa->tanggal_masuk ? $mahasiswa->tanggal_masuk->format('Y-m-d') : '') }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-4">
                                    <label for="dosen_wali_id" class="block text-sm font-medium text-gray-700">Dosen Wali</label>
                                    <select name="dosen_wali_id" id="dosen_wali_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">-- Pilih Dosen Wali --</option>
                                        @foreach($dosen as $d)
                                            <option value="{{ $d->id }}" {{ old('dosen_wali_id', $mahasiswa->dosen_wali_id) == $d->id ? 'selected' : '' }}>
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
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="L" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="tempat_lahir" class="block text-sm font-medium text-gray-700">Tempat Lahir <span class="text-red-500">*</span></label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal Lahir <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir ? $mahasiswa->tanggal_lahir->format('Y-m-d') : '') }}" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="telepon_orang_tua" class="block text-sm font-medium text-gray-700">No. Telepon Orang Tua</label>
                                    <input type="text" name="telepon_orang_tua" id="telepon_orang_tua" value="{{ old('telepon_orang_tua', $mahasiswa->telepon_orang_tua) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <!-- Alamat -->
                                <div class="col-span-6">
                                    <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <textarea name="alamat" id="alamat" rows="3" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                                    @error('alamat')
                                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Upload Ijazah -->
                                <div class="col-span-6">
                                    <label for="file_ijazah" class="block text-sm font-medium text-gray-700">Upload Ijazah</label>
                                    @if($mahasiswa->file_ijazah)
                                        <div class="mb-2 flex items-center justify-between">
                                            <a href="{{ route('mahasiswa.ijazah.download', $mahasiswa->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm flex items-center">
                                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                {{ basename($mahasiswa->file_ijazah) }}
                                            </a>
                                            <button type="button" onclick="if(confirm('Yakin ingin menghapus file ijazah ini?')) document.getElementById('delete-ijazah-form').submit()" class="text-red-600 hover:text-red-900 text-sm flex items-center ml-4">
                                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Hapus File
                                            </button>
                                        </div>
                                    @endif
                                    <input type="file" name="file_ijazah" id="file_ijazah" class="mt-1 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" accept=".pdf,.jpg,.jpeg,.png">
                                    <p class="mt-1 text-xs text-gray-500">Format: PDF, JPG, JPEG, PNG. Maks: 2MB.</p>
                                    @error('file_ijazah')
                                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Form moved to bottom of file -->
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab Content: Kesehatan -->
        <div id="content-kesehatan" class="tab-content hidden">
            <!-- Health Record Form -->
            <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6 mb-6">
                <div class="md:grid md:grid-cols-3 md:gap-6">
                    <div class="md:col-span-1">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Catatan Kesehatan</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Data fisik dan catatan kesehatan dasar.
                        </p>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <form action="{{ route('mahasiswa.health-record.update', $mahasiswa->id) }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-6 gap-6">
                                <div class="col-span-6 sm:col-span-3">
                                    <label for="golongan_darah" class="block text-sm font-medium text-gray-700">Golongan Darah</label>
                                    <select name="golongan_darah" id="golongan_darah" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm sm:text-sm">
                                        <option value="">-- Pilih --</option>
                                        @foreach(['A','B','AB','O'] as $gd)
                                            <option value="{{ $gd }}" {{ old('golongan_darah', $mahasiswa->healthRecord->golongan_darah ?? '') == $gd ? 'selected' : '' }}>{{ $gd }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="rhesus" class="block text-sm font-medium text-gray-700">Rhesus</label>
                                    <select name="rhesus" id="rhesus" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm sm:text-sm">
                                        <option value="">-- Pilih --</option>
                                        <option value="+" {{ old('rhesus', $mahasiswa->healthRecord->rhesus ?? '') == '+' ? 'selected' : '' }}>+</option>
                                        <option value="-" {{ old('rhesus', $mahasiswa->healthRecord->rhesus ?? '') == '-' ? 'selected' : '' }}>-</option>
                                    </select>
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="tinggi_badan" class="block text-sm font-medium text-gray-700">Tinggi Badan (cm)</label>
                                    <input type="number" name="tinggi_badan" id="tinggi_badan" value="{{ old('tinggi_badan', $mahasiswa->healthRecord->tinggi_badan ?? '') }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="berat_badan" class="block text-sm font-medium text-gray-700">Berat Badan (kg)</label>
                                    <input type="number" name="berat_badan" id="berat_badan" value="{{ old('berat_badan', $mahasiswa->healthRecord->berat_badan ?? '') }}" step="0.1" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6">
                                    <label for="alergi" class="block text-sm font-medium text-gray-700">Alergi</label>
                                    <textarea name="alergi" id="alergi" rows="2" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">{{ old('alergi', $mahasiswa->healthRecord->alergi ?? '') }}</textarea>
                                </div>

                                <div class="col-span-12 mt-4">
                                    <h4 class="font-medium text-gray-900 border-b pb-2 mb-4">Kontak Darurat</h4>
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="kontak_darurat_nama" class="block text-sm font-medium text-gray-700">Nama Kontak</label>
                                    <input type="text" name="kontak_darurat_nama" id="kontak_darurat_nama" value="{{ old('kontak_darurat_nama', $mahasiswa->healthRecord->kontak_darurat_nama ?? '') }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="kontak_darurat_telepon" class="block text-sm font-medium text-gray-700">No. Telepon</label>
                                    <input type="text" name="kontak_darurat_telepon" id="kontak_darurat_telepon" value="{{ old('kontak_darurat_telepon', $mahasiswa->healthRecord->kontak_darurat_telepon ?? '') }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="kontak_darurat_hubungan" class="block text-sm font-medium text-gray-700">Hubungan</label>
                                    <input type="text" name="kontak_darurat_hubungan" id="kontak_darurat_hubungan" value="{{ old('kontak_darurat_hubungan', $mahasiswa->healthRecord->kontak_darurat_hubungan ?? '') }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end">
                                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Simpan Data Kesehatan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Medical History -->
            <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6">
                <div class="md:grid md:grid-cols-3 md:gap-6">
                    <div class="md:col-span-1">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Riwayat Penyakit</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Daftar riwayat penyakit mahasiswa.
                        </p>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <!-- Add Form -->
                        <form action="{{ route('mahasiswa.medical.store', $mahasiswa->id) }}" method="POST" class="mb-8 bg-gray-50 p-4 rounded-md border border-gray-200">
                            @csrf
                            <h4 class="text-sm font-medium text-gray-900 mb-4">Tambah Riwayat Penyakit</h4>
                            <div class="grid grid-cols-6 gap-4">
                                <div class="col-span-6 sm:col-span-3">
                                    <label class="block text-xs font-medium text-gray-700">Jenis Penyakit</label>
                                    <input type="text" name="jenis_penyakit" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                    <label class="block text-xs font-medium text-gray-700">Tanggal Diagnosa</label>
                                    <input type="date" name="tanggal_diagnosa" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                </div>
                                <div class="col-span-6 sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-700">Status</label>
                                    <select name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                        <option value="dalam_perawatan">Dalam Perawatan</option>
                                        <option value="sembuh">Sembuh</option>
                                        <option value="kronis">Kronis</option>
                                    </select>
                                </div>
                                <div class="col-span-6 sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-700">Dokter</label>
                                    <input type="text" name="dokter_penanganan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                </div>
                                <div class="col-span-6">
                                    <label class="block text-xs font-medium text-gray-700">Keterangan</label>
                                    <input type="text" name="keterangan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                </div>
                                <div class="col-span-6 text-right">
                                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-xs font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                        Tambah
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- List -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penyakit</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diagnosa</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($mahasiswa->medicalHistory as $med)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $med->jenis_penyakit }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $med->tanggal_diagnosa->format('d M Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                @if($med->status === 'sembuh') bg-green-100 text-green-800
                                                @elseif($med->status === 'kronis') bg-red-100 text-red-800
                                                @else bg-yellow-100 text-yellow-800 @endif">
                                                {{ ucfirst(str_replace('_', ' ', $med->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <form action="{{ route('mahasiswa.medical.destroy', $med->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada riwayat medis.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Content: Akademik -->
        <div id="content-akademik" class="tab-content hidden">
            <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6">
                <!-- Add IPK Form -->
                <form action="{{ route('mahasiswa.ipk.store', $mahasiswa->id) }}" method="POST" class="mb-8 bg-gray-50 p-4 rounded-md border border-gray-200">
                    @csrf
                    <h4 class="text-sm font-medium text-gray-900 mb-4">Tambah Data Semester</h4>
                    <div class="grid grid-cols-6 gap-4">
                        <div class="col-span-6 sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700">Semester</label>
                            <input type="number" name="semester" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                        <div class="col-span-6 sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700">Tahun Akademik</label>
                            <input type="text" name="tahun_akademik" placeholder="2024/2025" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                        <div class="col-span-6 sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700">IPS</label>
                            <input type="number" name="ips" step="0.01" max="4.00" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                        <div class="col-span-6 sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700">IPK</label>
                            <input type="number" name="ipk" step="0.01" max="4.00" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                        <div class="col-span-6 sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700">SKS Semester</label>
                            <input type="number" name="sks_semester" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                        <div class="col-span-6 sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700">SKS Lulus</label>
                            <input type="number" name="sks_lulus" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                         <div class="col-span-6 sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700">SKS Kumulatif</label>
                            <input type="number" name="sks_kumulatif" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                        <div class="col-span-6 text-right">
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-xs font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                Tambah Semester
                            </button>
                        </div>
                    </div>
                </form>

                <!-- List -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Smt</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thn Ajar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IPS</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IPK</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKS Sem</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKS Tot</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($mahasiswa->ipkHistory->sortBy('semester') as $ipk)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $ipk->semester }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ipk->tahun_akademik }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $ipk->ips }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">{{ $ipk->ipk }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ipk->sks_semester }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ipk->sks_kumulatif }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <form action="{{ route('mahasiswa.ipk.destroy', $ipk->id) }}" method="POST" onsubmit="return confirm('Hapus data semester ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data akademik.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Form for Deleting Ijazah (Placed outside main form) -->
    @if($mahasiswa->file_ijazah)
        <form id="delete-ijazah-form" action="{{ route('mahasiswa.ijazah.delete', $mahasiswa->id) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    @endif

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
        const oldProdiId = "{{ old('program_studi_id', $mahasiswa->program_studi_id) }}";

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

    function switchTab(tabName) {
        // Hide all content
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        // Show selected content
        document.getElementById('content-' + tabName).classList.remove('hidden');
        
        // Reset tabs
        document.querySelectorAll('.tab-btn').forEach(el => {
            el.classList.remove('border-indigo-500', 'text-indigo-600');
            el.classList.add('border-transparent', 'text-gray-500');
        });
        
        // Highlight active tab
        const activeTab = document.getElementById('tab-' + tabName);
        activeTab.classList.remove('border-transparent', 'text-gray-500');
        activeTab.classList.add('border-indigo-500', 'text-indigo-600');
        
        // Store preference
        localStorage.setItem('activeMahasiswaTab', tabName);
    }

    // Load saved tab
    document.addEventListener('DOMContentLoaded', () => {
        const savedTab = localStorage.getItem('activeMahasiswaTab');
        if (savedTab) {
            switchTab(savedTab);
        }
    });
</script>
@endpush
@endsection
