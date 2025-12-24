@extends('layouts.admin')

@section('title', 'Kelola Kelas')

@section('content')
<div x-data="{ 
    showDeleteModal: false, 
    deleteUrl: '', 
    deleteTitle: 'Hapus Kelas',
    deleteMessage: '',
    showSuccessModal: {{ session('success') ? 'true' : 'false' }},
    successMessage: '{{ session('success') }}',
    showErrorModal: {{ session('error') ? 'true' : 'false' }},
    errorMessage: '{{ session('error') }}'
}" class="px-4 py-6 sm:px-0">
    <div class="space-y-4">
        

        <!-- Top Bar: Filters & Export Buttons -->
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <form method="GET" action="{{ route('kelas.index') }}" class="flex flex-wrap items-center gap-4">
                
                <!-- Per Page -->
                <div class="flex items-center">
                    <span class="text-sm text-gray-700 mr-2">Data</span>
                    <select name="per_page" onchange="this.form.submit()" class="block w-20 pl-3 pr-8 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                <!-- Filter: Dosen -->
                <div class="w-48">
                    <select name="dosen_id" onchange="this.form.submit()" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Semua Dosen</option>
                        @foreach($dosen as $d)
                            <option value="{{ $d->id }}" {{ request('dosen_id') == $d->id ? 'selected' : '' }}>{{ $d->user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter: Program Studi -->
                <div class="w-48">
                    <select name="program_studi" onchange="this.form.submit()" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Semua Prodi</option>
                        @foreach($programStudi as $p)
                            <option value="{{ $p->nama }}" {{ request('program_studi') == $p->nama ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>

                @if(request('dosen_id') || request('program_studi'))
                    <a href="{{ route('kelas.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Reset
                    </a>
                @endif

                <!-- Spacer -->
                <div class="flex-grow"></div>

                <!-- Export Buttons -->
                <div class="flex space-x-2">
                    <a href="{{ route('kelas.index') }}?export=excel" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        📊 Export Excel
                    </a>
                    <a href="{{ route('kelas.index') }}?export=pdf" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        📄 Export PDF
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Mata Kuliah</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Kode Kelas</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Dosen</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Tahun/Semester</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Jadwal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Kapasitas</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($kelas as $k)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900 border-r border-gray-200">
                            <div class="font-medium">{{ $k->mataKuliah->nama_mk }}</div>
                            <div class="text-xs text-gray-500">{{ $k->mataKuliah->kode_mk }} ({{ $k->mataKuliah->sks }} SKS)</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 border-r border-gray-200">
                            {{ $k->kode_kelas }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 border-r border-gray-200">
                            {{ $k->dosen->user->name ?? '-' }}
                            <div class="text-xs text-gray-500">{{ $k->dosen->nidn ?? $k->dosen->nip }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-r border-gray-200">
                            <div>{{ $k->tahun_akademik }}</div>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ ucfirst($k->semester) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 border-r border-gray-200">
                            @if($k->hari && $k->jam_mulai)
                                <div>{{ $k->hari }}</div>
                                <div class="text-xs">{{ \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($k->jam_selesai)->format('H:i') }}</div>
                                <div class="text-xs text-gray-400">{{ $k->ruangan ?? '-' }}</div>
                            @else
                                <span class="text-gray-400">Belum dijadwalkan</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-r border-gray-200">
                            @php
                                $enrolled = $k->krs->count();
                            @endphp
                            <span class="font-medium {{ $enrolled >= $k->kapasitas ? 'text-red-600' : 'text-green-600' }}">
                                {{ $enrolled }}/{{ $k->kapasitas }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('kelas.edit', $k->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white p-2 rounded-md transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </a>
                                <button type="button" 
                                        @click="showDeleteModal = true; deleteUrl = {{ json_encode(route('kelas.destroy', $k->id)) }}; deleteMessage = 'Apakah Anda yakin ingin menghapus kelas <span class=\'font-bold\'>{{ $k->mataKuliah->nama_mk }} - {{ $k->kode_kelas }}</span>? Data yang dihapus tidak dapat dikembalikan.'" 
                                        class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-md transition-colors" 
                                        title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                            Belum ada data kelas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bottom Bar: Add Button & Pagination -->
        <div class="flex flex-col md:flex-row justify-between items-center bg-white p-4 rounded-lg shadow-sm">
            <div class="mb-4 md:mb-0">
                <a href="{{ route('kelas.create') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white transition-colors duration-200 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-400"
                   style="background-color: rgb(253, 121, 121);"
                   onmouseover="this.style.backgroundColor='rgb(240, 100, 100)'"
                   onmouseout="this.style.backgroundColor='rgb(253, 121, 121)'">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Tambah Data
                </a>
            </div>
            
            <div class="w-full md:w-auto">
                {{ $kelas->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- Include Modal Components --}}
    @include('components.modal-components')
</div>
@endsection
