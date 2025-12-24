@extends('layouts.admin')

@section('title', 'Edit Dosen')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800">Edit Data Dosen</h2>
            <a href="{{ route('dosen.index') }}" class="text-gray-600 hover:text-gray-900 font-medium text-sm">&larr; Kembali</a>
        </div>
        
        <form action="{{ route('dosen.update', $dosen->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Section: Akun Pengguna -->
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 border-b pb-2">Informasi Akun</h3>
                </div>

                <!-- Nama Lengkap -->
                <div class="col-span-1 md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $dosen->user->name) }}" required 
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $dosen->user->email) }}" required 
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Password (Optional) -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password Baru (Opsional)</label>
                    <input type="password" name="password" id="password" placeholder="Isi hanya jika ingin mengubah password"
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password baru"
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                </div>

                <!-- Avatar -->
                <div class="col-span-1 md:col-span-2">
                    <label for="avatar" class="block text-sm font-medium text-gray-700">Foto Profil</label>
                    <div class="mt-1 flex items-center">
                        <div class="flex-shrink-0 h-12 w-12 mr-5">
                            @if($dosen->user->avatar)
                                <img class="h-12 w-12 rounded-full object-cover" src="{{ asset('storage/' . $dosen->user->avatar) }}" alt="Avatar">
                            @else
                                <span class="inline-block h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                    <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </span>
                            @endif
                        </div>
                        <input type="file" name="avatar" id="avatar" class="bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah foto. (JPG, PNG, GIF max 2MB)</p>
                </div>
                
                <!-- Section: Data Dosen -->
                <div class="col-span-1 md:col-span-2 mt-4">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 border-b pb-2">Data Dosen</h3>
                </div>

                <!-- NIDN -->
                <div>
                    <label for="nidn" class="block text-sm font-medium text-gray-700">NIDN (Nomor Induk Dosen Nasional)</label>
                    <input type="text" name="nidn" id="nidn" value="{{ old('nidn', $dosen->nidn) }}" required 
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @error('nidn') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- NIP -->
                <div>
                    <label for="nip" class="block text-sm font-medium text-gray-700">NIP (Optional)</label>
                    <input type="text" name="nip" id="nip" value="{{ old('nip', $dosen->nip) }}" 
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @error('nip') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Fakultas -->
                <div>
                    <label for="fakultas_id" class="block text-sm font-medium text-gray-700">Fakultas</label>
                    <select name="fakultas_id" id="fakultas_id" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                         <option value="">Pilih Fakultas</option>
                         @foreach($fakultas as $f)
                            <option value="{{ $f->id }}" {{ old('fakultas_id', $dosen->fakultas_id) == $f->id ? 'selected' : '' }}>{{ $f->nama }}</option>
                         @endforeach
                    </select>
                    @error('fakultas_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Program Studi -->
                <div>
                    <label for="program_studi_id" class="block text-sm font-medium text-gray-700">Program Studi</label>
                    <select name="program_studi_id" id="program_studi_id" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Pilih Program Studi</option>
                         @foreach($programStudi as $p)
                             <option value="{{ $p->id }}" {{ old('program_studi_id', $dosen->program_studi_id) == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                         @endforeach
                    </select>
                    @error('program_studi_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fakultasSelect = document.getElementById('fakultas_id');
        const prodiSelect = document.getElementById('program_studi_id');
        const oldProdiId = "{{ old('program_studi_id', $dosen->program_studi_id) }}";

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
                
                 <!-- Jenis Kelamin -->
                <div>
                    <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                     @error('jenis_kelamin') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Status Kepegawaian -->
                <div>
                     <label for="status_kepegawaian" class="block text-sm font-medium text-gray-700">Status Kepegawaian</label>
                    <select name="status_kepegawaian" id="status_kepegawaian" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                         <option value="">Pilih Status</option>
                         <option value="Dosen Tetap" {{ old('status_kepegawaian', $dosen->status_kepegawaian) == 'Dosen Tetap' ? 'selected' : '' }}>Dosen Tetap</option>
                         <option value="Dosen Tidak Tetap" {{ old('status_kepegawaian', $dosen->status_kepegawaian) == 'Dosen Tidak Tetap' ? 'selected' : '' }}>Dosen Tidak Tetap</option>
                         <option value="PNS" {{ old('status_kepegawaian', $dosen->status_kepegawaian) == 'PNS' ? 'selected' : '' }}>PNS</option>
                         <option value="Dosen Luar Biasa" {{ old('status_kepegawaian', $dosen->status_kepegawaian) == 'Dosen Luar Biasa' ? 'selected' : '' }}>Dosen Luar Biasa</option>
                    </select>
                     @error('status_kepegawaian') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                 <!-- Pendidikan Terakhir -->
                <div>
                     <label for="pendidikan_terakhir" class="block text-sm font-medium text-gray-700">Pendidikan Terakhir</label>
                    <select name="pendidikan_terakhir" id="pendidikan_terakhir" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                         <option value="">Pilih Jenjang</option>
                         <option value="S2" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir) == 'S2' ? 'selected' : '' }}>S2</option>
                         <option value="S3" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir) == 'S3' ? 'selected' : '' }}>S3</option>
                    </select>
                     @error('pendidikan_terakhir') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Universitas Pendidikan -->
                <div>
                     <label for="universitas_pendidikan" class="block text-sm font-medium text-gray-700">Universitas Pendidikan</label>
                      <input type="text" name="universitas_pendidikan" id="universitas_pendidikan" value="{{ old('universitas_pendidikan', $dosen->universitas_pendidikan) }}" required 
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                     @error('universitas_pendidikan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                
                 <!-- Bidang Keahlian -->
                <div>
                     <label for="bidang_keahlian" class="block text-sm font-medium text-gray-700">Bidang Keahlian</label>
                      <input type="text" name="bidang_keahlian" id="bidang_keahlian" value="{{ old('bidang_keahlian', $dosen->bidang_keahlian) }}" required 
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                     @error('bidang_keahlian') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal Mulai Mengajar -->
                <div>
                     <label for="tanggal_mulai_mengajar" class="block text-sm font-medium text-gray-700">Tanggal Mulai Mengajar</label>
                      <input type="date" name="tanggal_mulai_mengajar" id="tanggal_mulai_mengajar" value="{{ old('tanggal_mulai_mengajar', $dosen->tanggal_mulai_mengajar ? $dosen->tanggal_mulai_mengajar->format('Y-m-d') : '') }}" required 
                           class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                     @error('tanggal_mulai_mengajar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Alamat -->
                <div class="col-span-1 md:col-span-2">
                    <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">{{ old('alamat', $dosen->alamat) }}</textarea>
                    @error('alamat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-black text-sm font-bold rounded-none text-black bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
