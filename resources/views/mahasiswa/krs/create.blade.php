@extends('layouts.mahasiswa')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <!-- Mahasiswa Info -->
                <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg p-4 mb-6 border border-indigo-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-600">Mahasiswa: <span class="font-bold text-gray-900">{{ $mahasiswa->user->name }}</span> ({{ $mahasiswa->nim }})</p>
                            <p class="text-xs text-gray-500 mt-1">Pilih mata kuliah yang tersedia untuk ditambahkan ke KRS Anda</p>
                        </div>
                        <a href="{{ route('mahasiswa.krs.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">
                            &larr; Kembali ke KRS
                        </a>
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Pilih Mata Kuliah</h2>
                    <p class="text-sm text-gray-600 mt-1">Semua mata kuliah yang dibuat oleh admin tersedia untuk diambil</p>
                </div>

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                <form action="{{ route('mahasiswa.krs.store') }}" method="POST">
                    @csrf
                    <div class="overflow-x-auto relative">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left w-10">
                                        <input type="checkbox" id="checkAll" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Kuliah</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas / Jadwal</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosen</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun/Sem</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kuota</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($kelas as $k)
                                @php
                                    $enrolledCount = $k->krs->count();
                                    $isFull = $enrolledCount >= $k->kapasitas;
                                    $availableSeats = max(0, $k->kapasitas - $enrolledCount);
                                @endphp
                                <tr class="hover:bg-gray-50 {{ $isFull ? 'bg-red-50' : '' }}">
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if(!$isFull)
                                            <input type="checkbox" name="kelas_ids[]" value="{{ $k->id }}" class="class-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        @endif
                                    </td>
                                    <!-- Merged Mata Kuliah -->
                                    <td class="px-4 py-4">
                                        <div class="text-sm font-bold text-gray-900">{{ $k->mataKuliah->nama_mk }}</div>
                                        <div class="text-xs text-indigo-600 font-medium">{{ $k->mataKuliah->kode_mk }} • {{ $k->mataKuliah->sks }} SKS</div>
                                    </td>
                                    <!-- Merged Kelas & Jadwal -->
                                    <td class="px-4 py-4">
                                        <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-1">
                                            Kelas {{ $k->kode_kelas }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            @if($k->hari && $k->jam_mulai)
                                                {{ $k->hari }}<br>
                                                {{ \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($k->jam_selesai)->format('H:i') }}
                                            @else
                                                Belum dijadwalkan
                                            @endif
                                        </div>
                                    </td>
                                    <!-- Merged Dosen -->
                                    <td class="px-4 py-4">
                                        <div class="text-sm text-gray-900">{{ $k->dosen->user->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ $k->dosen->nidn ?? $k->dosen->nip }}</div>
                                    </td>
                                    <!-- Merged Semester -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $k->tahun_akademik }}</div>
                                        <div class="text-xs text-gray-500">{{ ucfirst($k->semester) }}</div>
                                    </td>
                                    <!-- Kuota -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <span class="font-bold text-sm {{ $isFull ? 'text-red-600' : ($availableSeats <= 5 ? 'text-yellow-600' : 'text-green-600') }}">
                                                {{ $enrolledCount }}/{{ $k->kapasitas }}
                                            </span>
                                            @if($isFull)
                                                <span class="ml-2 px-2 py-0.5 text-[10px] font-semibold rounded-full bg-red-100 text-red-800">Penuh</span>
                                            @elseif($availableSeats <= 5)
                                                <span class="ml-2 px-2 py-0.5 text-[10px] font-semibold rounded-full bg-yellow-100 text-yellow-800">Sisa Sedikit</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Tidak ada kelas yang tersedia saat ini atau semua kelas sudah diambil.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Centered Submit Button -->
                    <div class="mt-6 flex justify-center pb-6">
                        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 w-full md:w-auto md:min-w-[200px] justify-center transition-colors">
                            Ambil Mata Kuliah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
    </div>
</div>

<script>
    document.getElementById('checkAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.class-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
</script>
@endsection
