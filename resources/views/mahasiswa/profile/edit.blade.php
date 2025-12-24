@extends('layouts.mahasiswa')

@section('title', 'Edit Profil Saya')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Profil Saya</h2>

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <form action="{{ route('mahasiswa.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-2xl">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Profil</h3>
                        <div class="flex items-start space-x-6">
                            <div class="shrink-0">
                                <div id="avatarPreview">
                                    @if($mahasiswa->user->avatar)
                                        <img class="h-24 w-24 object-cover rounded-full" src="{{ asset('storage/' . $mahasiswa->user->avatar) }}" alt="Avatar" id="avatarImage" />
                                    @else
                                        <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-3xl font-bold" style="background-color: rgb(253, 121, 121);" id="avatarInitial">
                                            {{ substr($mahasiswa->user->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Foto Baru</label>
                                <input type="file" name="avatar" id="avatarInput" accept="image/*" onchange="previewAvatar(this)" class="mt-1 block w-full text-sm text-slate-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:text-white
                                    file:bg-[rgb(253,121,121)]
                                    hover:file:bg-[rgb(240,100,100)]
                                    file:cursor-pointer" />
                                <p class="mt-1 text-sm text-gray-500">JPG, JPEG atau PNG. Maksimal 2MB.</p>
                                
                                @if($mahasiswa->user->avatar)
                                    <div class="mt-3">
                                        </form>
                                        <form action="{{ route('mahasiswa.profile.avatar.delete') }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                                Hapus Foto
                                            </button>
                                        </form>
                                        <form action="{{ route('mahasiswa.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-2xl" style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="name" value="{{ $mahasiswa->user->name }}">
                                            <input type="hidden" name="email" value="{{ $mahasiswa->user->email }}">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $mahasiswa->user->name) }}" required
                            class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $mahasiswa->user->email) }}" required
                            class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="col-span-6 sm:col-span-4">
                        <label class="block font-medium text-sm text-gray-700" for="file_ijazah">
                            Upload Ijazah
                        </label>
                        @if($mahasiswa->file_ijazah)
                            <div class="mb-2">
                                 <a href="{{ route('mahasiswa.ijazah.download', $mahasiswa->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Lihat Ijazah Saat Ini
                                </a>
                            </div>
                        @endif
                        <input class="mt-1 block w-full text-sm text-slate-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-md file:border-0
                                  file:text-sm file:font-semibold
                                  file:text-white
                                  file:bg-[rgb(253,121,121)]
                                  hover:file:bg-[rgb(240,100,100)]
                                  file:cursor-pointer
                                  border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm" 
                               id="file_ijazah" type="file" name="file_ijazah" accept=".pdf,.jpg,.jpeg,.png">
                        <p class="text-sm text-gray-500 mt-1">Format: PDF, JPG, JPEG, PNG. Maks: 2MB.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">NIM</label>
                        <input type="text" value="{{ $mahasiswa->nim }}" disabled
                            class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md bg-gray-100 text-gray-500 cursor-not-allowed">
                        <p class="mt-1 text-xs text-gray-500">NIM tidak dapat diubah.</p>
                    </div>

                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Ganti Password</h3>
                        
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                                <input type="password" name="password" id="password" autocomplete="new-password"
                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-6">
                        <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white hover:opacity-90 transition-opacity" style="background-color: rgb(253, 121, 121);">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewAvatar(input) {
    const preview = document.getElementById('avatarPreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = '<img class="h-24 w-24 object-cover rounded-full" src="' + e.target.result + '" alt="Preview" id="avatarImage">';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
