@extends('layouts.dosen')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="min-h-screen bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg"> <!-- Changed bg-green-600 to bg-white -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-gray-800 text-xl font-bold">Dashboard Dosen</h1> <!-- Changed text-white to text-gray-800 -->
                </div>
                <div class="flex items-center">
                    <span class="text-gray-800 mr-4">{{ Auth::user()->name }}</span> <!-- Changed text-white to text-gray-800 -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium"> <!-- Changed button style for better contrast -->
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Selamat Datang, {{ Auth::user()->name }}!</h2>
                    <p class="text-gray-600 mb-6">Anda login sebagai <span class="font-semibold">Dosen</span></p>
                    
                    @if(Auth::user()->dosen)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                        <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                            <h3 class="text-lg font-semibold text-green-900 mb-4">Data Kepegawaian</h3>
                            <div class="space-y-2">
                                <p class="text-sm text-gray-600"><span class="font-semibold">NIDN:</span> {{ Auth::user()->dosen->nidn }}</p>
                                <p class="text-sm text-gray-600"><span class="font-semibold">Fakultas:</span> {{ Auth::user()->dosen->fakultas->nama ?? '-' }}</p>
                                <p class="text-sm text-gray-600"><span class="font-semibold">Program Studi:</span> {{ Auth::user()->dosen->programStudi->nama ?? '-' }}</p>
                                <p class="text-sm text-gray-600"><span class="font-semibold">Jabatan Akademik:</span> {{ Auth::user()->dosen->jabatan_akademik ?? '-' }}</p>
                                <p class="text-sm text-gray-600"><span class="font-semibold">Status:</span> {{ Auth::user()->dosen->status_kepegawaian }}</p>
                            </div>
                        </div>
                        
                        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                            <h3 class="text-lg font-semibold text-blue-900 mb-4">Informasi Akademik</h3>
                            <div class="space-y-2">
                                <p class="text-sm text-gray-600"><span class="font-semibold">Pendidikan Terakhir:</span> {{ Auth::user()->dosen->pendidikan_terakhir }}</p>
                                <p class="text-sm text-gray-600"><span class="font-semibold">Universitas:</span> {{ Auth::user()->dosen->universitas_pendidikan }}</p>
                                <p class="text-sm text-gray-600"><span class="font-semibold">Bidang Keahlian:</span> {{ Auth::user()->dosen->bidang_keahlian }}</p>
                                <p class="text-sm text-gray-600"><span class="font-semibold">Mulai Mengajar:</span> {{ Auth::user()->dosen->tanggal_mulai_mengajar->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-yellow-800">
                            <span class="font-semibold">Info:</span> Fitur lengkap seperti Kelas, Penilaian, dan Penelitian akan segera tersedia.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
