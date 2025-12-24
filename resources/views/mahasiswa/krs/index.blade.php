@extends('layouts.mahasiswa')

@section('title', 'KRS Saya')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <!-- Mahasiswa Info Header -->
                <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg p-6 mb-6 border border-indigo-100">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">NIM</p>
                            <p class="text-lg font-bold text-gray-900">{{ $mahasiswa->nim }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Nama</p>
                            <p class="text-lg font-bold text-gray-900">{{ $mahasiswa->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Program Studi</p>
                            <p class="text-lg font-bold text-gray-900">{{ $mahasiswa->program_studi }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Kartu Rencana Studi (KRS)</h2>
                    <a href="{{ route('mahasiswa.krs.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        + Tambah Mata Kuliah
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun Ajaran</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode MK</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Kuliah</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKS</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Dosen</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Dosen</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jadwal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($krs as $k)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $k->tahun_akademik }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ucfirst($k->semester) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-indigo-600">{{ $k->kelas->mataKuliah->kode_mk }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $k->kelas->mataKuliah->nama_mk }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $k->kelas->mataKuliah->sks }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $k->kelas->kode_kelas }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $k->kelas->dosen->nidn ?? $k->kelas->dosen->nip }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $k->kelas->dosen->user->name ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($k->kelas->hari && $k->kelas->jam_mulai)
                                        {{ $k->kelas->hari }}, {{ \Carbon\Carbon::parse($k->kelas->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($k->kelas->jam_selesai)->format('H:i') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($k->status == 'disetujui') bg-green-100 text-green-800
                                        @elseif($k->status == 'ditolak') bg-red-100 text-red-800
                                        @elseif($k->status == 'diajukan') bg-blue-100 text-blue-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($k->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    @if($k->status == 'draft' || $k->status == 'diajukan')
                                    <form action="{{ route('mahasiswa.krs.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Batalkan pengambilan mata kuliah ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Batal/Hapus</button>
                                    </form>
                                    @else
                                    <span class="text-gray-400 cursor-not-allowed">Hapus</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada mata kuliah yang diambil.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="4" class="px-6 py-3 text-right text-sm font-bold text-gray-900">Total SKS:</td>
                                <td class="px-6 py-3 text-left text-sm font-bold text-indigo-600" colspan="7">{{ $totalSks }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
