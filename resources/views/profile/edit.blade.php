@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Profil</h2>

            @if(session('success'))
                <div class="mb-4 bg-green-50 border-l-4 border-green-400 p-4">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Avatar Upload -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Profil</h3>
                <div class="flex items-start space-x-6">
                    <div class="shrink-0">
                        <div id="avatarPreview">
                            @if(Auth::user()->avatar)
                                <img class="h-24 w-24 object-cover rounded-full" src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" id="avatarImage">
                            @else
                                <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-3xl font-bold" style="background-color: rgb(253, 121, 121);" id="avatarInitial">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="flex-1">
                        <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Upload Foto Baru
                                </label>
                                <input type="file" name="avatar" id="avatarInput" accept="image/*" required
                                    onchange="previewAvatar(this)"
                                    class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:text-white
                                    hover:file:opacity-90
                                    @error('avatar') border-red-500 @enderror"
                                    style="file:background-color: rgb(253, 121, 121);">
                                @error('avatar')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-sm text-gray-500">JPG, JPEG atau PNG. Maksimal 2MB.</p>
                            </div>
                            <div class="flex space-x-3">
                                <button type="submit" class="text-white px-4 py-2 rounded-md text-sm font-medium hover:opacity-90 transition-opacity" style="background-color: rgb(253, 121, 121);">
                                    Upload Foto
                                </button>
                                
                                @if(Auth::user()->avatar)
                                    </form>
                                    <form action="{{ route('profile.avatar.delete') }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                            Hapus Foto
                                        </button>
                                    </form>
                                    <form style="display: none;">
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Akun</h3>
                <div class="bg-gray-50 p-4 rounded-lg space-y-2">
                    <p class="text-sm text-gray-600"><span class="font-semibold">Username:</span> {{ Auth::user()->username }}</p>
                    <p class="text-sm text-gray-600"><span class="font-semibold">Nama:</span> {{ Auth::user()->name }}</p>
                    <p class="text-sm text-gray-600"><span class="font-semibold">Email:</span> {{ Auth::user()->email }}</p>
                    <p class="text-sm text-gray-600"><span class="font-semibold">Role:</span> {{ ucfirst(Auth::user()->role) }}</p>
                </div>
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
