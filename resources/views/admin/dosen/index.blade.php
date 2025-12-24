@extends('layouts.admin')

@section('title', 'Kelola Dosen')

@section('content')
<div x-data="{ 
    showDeleteModal: false, 
    deleteUrl: '', 
    deleteTitle: 'Hapus Data Dosen',
    deleteMessage: '',
    showSuccessModal: {{ session('success') ? 'true' : 'false' }},
    successMessage: '{{ session('success') }}',
    showErrorModal: {{ session('error') ? 'true' : 'false' }},
    errorMessage: '{{ session('error') }}'
}" class="px-4 py-6 sm:px-0">
    <div class="space-y-4">
        
        <!-- Top Bar: Filters & Exports -->
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <form action="{{ route('dosen.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
                
                <!-- Per Page -->
                <div class="flex items-center">
                    <span class="text-sm text-gray-700 mr-2">Data</span>
                    <select name="per_page" onchange="this.form.submit()" class="block w-20 pl-3 pr-8 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>

                <!-- Filter: Prodi -->
                <div class="w-48">
                    <select name="program_studi" onchange="this.form.submit()" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Semua Prodi</option>
                        @foreach($programStudi as $p)
                            <option value="{{ $p->id }}" {{ request('program_studi') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Nama -->
                <div class="flex rounded-md shadow-sm">
                    <input type="text" name="search_nama" value="{{ request('search_nama') }}" class="focus:ring-indigo-500 focus:border-indigo-500 block w-40 sm:text-sm border-gray-300 rounded-l-md" placeholder="Cari Nama...">
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 shadow-sm text-sm font-medium rounded-r-md text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                        <svg class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>

                <!-- Search NIDN -->
                <div class="flex rounded-md shadow-sm">
                    <input type="text" name="search_nidn" value="{{ request('search_nidn') }}" class="focus:ring-indigo-500 focus:border-indigo-500 block w-40 sm:text-sm border-gray-300 rounded-l-md" placeholder="Cari NIDN...">
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 shadow-sm text-sm font-medium rounded-r-md text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                        <svg class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>

                @if(request('search_nama') || request('search_nidn') || request('program_studi'))
                    <a href="{{ route('dosen.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Reset
                    </a>
                @endif

                <div class="flex-grow"></div>

                <!-- Export Buttons -->
                <div class="flex space-x-2">
                    <a href="{{ route('dosen.export.excel') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        📊 Export Excel
                    </a>
                    <a href="{{ route('dosen.export.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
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
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">NIDN</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">NAMA</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Prodi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-200">Fakultas</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($dosen as $d)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 border-r border-gray-200">
                            {{ $d->nidn }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-r border-gray-200">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 mr-3">
                                     @if($d->user->avatar)
                                        <img class="h-8 w-8 rounded-full object-cover" src="{{ asset('storage/' . $d->user->avatar) }}" alt="">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold text-xs">
                                            {{ substr($d->user->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                {{ $d->user->name }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 border-r border-gray-200">
                            {{ $d->programStudi->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 border-r border-gray-200">
                            {{ $d->fakultas->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('dosen.edit', $d->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white p-2 rounded-md transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </a>
                                <button type="button" 
                                        @click="showDeleteModal = true; deleteUrl = {{ json_encode(route('dosen.destroy', $d->id)) }}; deleteMessage = 'Apakah Anda yakin ingin menghapus data dosen <span class=\'font-bold\'>{{ $d->user->name }}</span>? Data yang dihapus tidak dapat dikembalikan.'" 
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
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            Belum ada data dosen.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bottom Bar: Add Button & Pagination -->
        <div class="flex flex-col md:flex-row justify-between items-center bg-white p-4 rounded-lg shadow-sm">
            <div class="mb-4 md:mb-0">
                <a href="{{ route('dosen.create') }}" 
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
                {{ $dosen->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- Include Modal Components --}}
    @include('components.modal-components')
</div>
@endsection
