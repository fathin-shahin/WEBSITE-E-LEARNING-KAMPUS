@extends('layouts.admin')

@section('title', 'Kelola Mahasiswa')

@section('content')
<div x-data="{ 
    showModal: false, 
    selectedMahasiswa: null, 
    showDeleteModal: false, 
    deleteUrl: '', 
    deleteTitle: 'Hapus Data Mahasiswa',
    deleteMessage: '',
    showSuccessModal: {{ session('success') ? 'true' : 'false' }},
    successMessage: '{{ session('success') }}',
    showErrorModal: {{ session('error') ? 'true' : 'false' }},
    errorMessage: '{{ session('error') }}'
}" class="px-4 py-6 sm:px-0">
    <div class="space-y-4"> <!-- Reduced spacing -->
        
        <!-- Top Bar: Filters & Exports -->
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <form action="{{ route('mahasiswa.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
                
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

                <!-- Filter 1: Prodi -->
                <div class="w-48">
                    <select name="program_studi_id" onchange="this.form.submit()" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Semua Prodi</option>
                        @foreach($programStudi as $p)
                            <option value="{{ $p->id }}" {{ request('program_studi_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter 2: Status -->
                <div class="w-40">
                     <select name="status" onchange="this.form.submit()" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Cuti" {{ request('status') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                        <option value="Lulus" {{ request('status') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="Non-Aktif" {{ request('status') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>

                <!-- Search -->
                <!-- Search Nama -->
                <div class="flex rounded-md shadow-sm">
                    <input type="text" name="search_nama" value="{{ request('search_nama') }}" class="focus:ring-indigo-500 focus:border-indigo-500 block w-40 sm:text-sm border-gray-300 rounded-l-md" placeholder="Cari Nama...">
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 shadow-sm text-sm font-medium rounded-r-md text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                        <svg class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>

                <!-- Search NIM -->
                <div class="flex rounded-md shadow-sm">
                    <input type="text" name="search_nim" value="{{ request('search_nim') }}" class="focus:ring-indigo-500 focus:border-indigo-500 block w-40 sm:text-sm border-gray-300 rounded-l-md" placeholder="Cari NIM...">
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 shadow-sm text-sm font-medium rounded-r-md text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                        <svg class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>

                @if(request('search_nama') || request('search_nim') || request('program_studi_id') || request('status'))
                    <a href="{{ route('mahasiswa.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Reset
                    </a>
                @endif

                <!-- Spacer -->
                <div class="flex-grow"></div>

                <!-- Export Buttons -->
                <div class="flex space-x-2">
                    <a href="{{ route('mahasiswa.export.excel') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        📊 Export Excel
                    </a>
                    <a href="{{ route('mahasiswa.export.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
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
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">NIM</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">NAMA</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200 w-1/3">Detail</th> <!-- Space spacer -->
                        <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Ijazah</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($mahasiswa as $m)
                    <tr class="cursor-pointer transition-colors duration-200 hover:bg-blue-200 ease-in-out hover:delay-100"
                        @click='selectedMahasiswa = {!! $m->load(["user", "programStudi", "fakultas"])->toJson(JSON_HEX_APOS) !!}; showModal = true'>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 border-r border-gray-200">
                            {{ $m->nim }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-r border-gray-200">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 mr-3">
                                     @if($m->user->avatar)
                                        <img class="h-8 w-8 rounded-full object-cover" src="{{ asset('storage/' . $m->user->avatar) }}" alt="">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold text-xs">
                                            {{ substr($m->user->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                {{ $m->user->name }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 border-r border-gray-200">
                            <span class="block text-xs">{{ $m->programStudi->nama ?? '-' }}</span>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if(strtolower($m->status) === 'aktif') bg-green-100 text-green-800
                                @elseif(strtolower($m->status) === 'lulus') bg-blue-100 text-blue-800
                                @elseif(strtolower($m->status) === 'cuti') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $m->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-left text-sm text-gray-500 border-r border-gray-200">
                             @if($m->file_ijazah)
                                <div class="flex flex-col items-center justify-center space-y-1">
                                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="truncate w-24 text-center text-xs" title="{{ basename($m->file_ijazah) }}">
                                        {{ Str::limit(basename($m->file_ijazah), 15) }}
                                    </span>
                                </div>
                            @else
                                <span class="text-gray-400 text-xs text-center block">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex justify-center space-x-2">
                                @if($m->file_ijazah)
                                    <a href="{{ route('mahasiswa.ijazah.download', $m->id) }}" 
                                       class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-md transition-colors"
                                       title="Download Ijazah">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </a>
                                @endif
                                <a href="{{ route('mahasiswa.edit', $m->id) }}" 
                                   @click.stop 
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white p-2 rounded-md transition-colors"
                                   title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </a>
                                <!-- Delete Button -->
                                <button type="button" 
                                        @click.stop="showDeleteModal = true; deleteUrl = {{ json_encode(route('mahasiswa.destroy', $m->id)) }}; deleteMessage = 'Apakah Anda yakin ingin menghapus data mahasiswa <span class=\'font-bold\'>{{ $m->user->name }}</span>? Data yang dihapus tidak dapat dikembalikan.'" 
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
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500"> <!-- Adjusted colspan -->
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bottom Bar: Add Button & Pagination -->
        <div class="flex flex-col md:flex-row justify-between items-center bg-white p-4 rounded-lg shadow-sm">
            <div class="mb-4 md:mb-0">
                <a href="{{ route('mahasiswa.create') }}" 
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
                {{ $mahasiswa->withQueryString()->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Detail Data Mahasiswa -->
    <div x-show="showModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showModal = false"></div>

        <!-- Modal Panel -->
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
            <div class="relative bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="w-full mt-3 text-center sm:mt-0 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                                Detail Mahasiswa
                            </h3>
                            
                            <template x-if="selectedMahasiswa">
                                <div class="flex flex-col items-center sm:items-start">
                                    <!-- Avatar -->
                                    <div class="mb-4">
                                        <template x-if="selectedMahasiswa.user && selectedMahasiswa.user.avatar">
                                            <img :src="'/storage/' + selectedMahasiswa.user.avatar" class="h-24 w-24 rounded-full object-cover border-4 border-indigo-50" alt="Avatar">
                                        </template>
                                        <template x-if="!selectedMahasiswa.user || !selectedMahasiswa.user.avatar">
                                             <div class="h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold text-3xl">
                                                <span x-text="selectedMahasiswa.user ? selectedMahasiswa.user.name.charAt(0) : '?'"></span>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Info Grid -->
                                    <div class="w-full grid grid-cols-1 gap-y-2 text-sm">
                                        <div class="flex justify-between border-b py-2">
                                            <span class="font-semibold text-gray-600">Nama:</span>
                                            <span class="text-gray-900" x-text="selectedMahasiswa.user ? selectedMahasiswa.user.name : '-'"></span>
                                        </div>
                                        <div class="flex justify-between border-b py-2">
                                            <span class="font-semibold text-gray-600">NIM:</span>
                                            <span class="text-gray-900" x-text="selectedMahasiswa.nim"></span>
                                        </div>
                                        <div class="flex justify-between border-b py-2">
                                            <span class="font-semibold text-gray-600">Program Studi:</span>
                                            <span class="text-gray-900" x-text="selectedMahasiswa.program_studi ? selectedMahasiswa.program_studi.nama : '-'"></span>
                                        </div>
                                        <div class="flex justify-between border-b py-2">
                                            <span class="font-semibold text-gray-600">Fakultas:</span>
                                            <span class="text-gray-900" x-text="selectedMahasiswa.fakultas ? selectedMahasiswa.fakultas.nama : '-'"></span>
                                        </div>
                                        <div class="flex justify-between border-b py-2">
                                            <span class="font-semibold text-gray-600">Status:</span>
                                            <span :class="{
                                                'bg-green-100 text-green-800': selectedMahasiswa.status === 'Aktif',
                                                'bg-blue-100 text-blue-800': selectedMahasiswa.status === 'Lulus',
                                                'bg-yellow-100 text-yellow-800': selectedMahasiswa.status === 'Cuti',
                                                'bg-red-100 text-red-800': selectedMahasiswa.status === 'Non-Aktif'
                                            }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="selectedMahasiswa.status"></span>
                                        </div>
                                        <div class="flex justify-between border-b py-2">
                                            <span class="font-semibold text-gray-600">Tempat, Tgl Lahir:</span>
                                            <span class="text-gray-900" x-text="(selectedMahasiswa.tempat_lahir || '-') + ', ' + (selectedMahasiswa.tanggal_lahir ? new Date(selectedMahasiswa.tanggal_lahir).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-')"></span>
                                        </div>
                                        <div class="flex justify-between py-2">
                                            <span class="font-semibold text-gray-600">Alamat:</span>
                                            <span class="text-gray-900 text-right w-1/2" x-text="selectedMahasiswa.alamat || '-'"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="showModal = false">
                        Tutup
                    </button>
                    <!-- Optional: Add Edit Button in Modal -->
                   <template x-if="selectedMahasiswa">
                        <a :href="'/mahasiswa/' + selectedMahasiswa.id + '/edit'" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Edit Data
                        </a>
                   </template>
                </div>
            </div>
        </div>
    </div>

    {{-- Include Modal Components --}}
    @include('components.modal-components')
</div>
@endsection
