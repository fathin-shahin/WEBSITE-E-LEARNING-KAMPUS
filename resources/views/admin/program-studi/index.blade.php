@extends('layouts.admin')

@section('title', 'Kelola Program Studi')

@section('content')
<div x-data="{ 
    showDeleteModal: false, 
    deleteUrl: '', 
    deleteTitle: 'Hapus Program Studi',
    deleteMessage: '',
    showSuccessModal: {{ session('success') ? 'true' : 'false' }},
    successMessage: '{{ session('success') }}',
    showErrorModal: {{ session('error') ? 'true' : 'false' }},
    errorMessage: '{{ session('error') }}'
}" class="px-4 py-6 sm:px-0">
    <div class="space-y-4">
        
        <!-- Top Bar -->
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">Data Program Studi</h2>
                <a href="{{ route('program-studi.create') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white transition-colors duration-200 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-400"
                   style="background-color: rgb(253, 121, 121);"
                   onmouseover="this.style.backgroundColor='rgb(240, 100, 100)'"
                   onmouseout="this.style.backgroundColor='rgb(253, 121, 121)'">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Tambah Program Studi
                </a>
            </div>

            <!-- Filter -->
            <form action="{{ route('program-studi.index') }}" method="GET" class="flex items-center gap-4">
                <select name="fakultas_id" onchange="this.form.submit()" class="block w-64 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="">Semua Fakultas</option>
                    @foreach($fakultas as $f)
                        <option value="{{ $f->id }}" {{ request('fakultas_id') == $f->id ? 'selected' : '' }}>{{ $f->nama }}</option>
                    @endforeach
                </select>
            </form>
        </div>


        <!-- Table -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Nama Program Studi</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Fakultas</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase">Jenjang</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($programStudi as $ps)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $ps->kode }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $ps->nama }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $ps->fakultas->nama }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                            {{ $ps->jenjang }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $ps->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $ps->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="{{ route('program-studi.edit', $ps->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold mr-3">Edit</a>
                            <button type="button" 
                                    @click="showDeleteModal = true; deleteUrl = {{ json_encode(route('program-studi.destroy', $ps->id)) }}; deleteMessage = 'Apakah Anda yakin ingin menghapus program studi <span class=\'font-bold\'>{{ $ps->nama }}</span>? Data yang dihapus tidak dapat dikembalikan.'" 
                                    class="text-red-600 hover:text-red-900 font-bold">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            Belum ada data program studi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-white p-4 rounded-lg shadow-sm">
            {{ $programStudi->withQueryString()->links() }}
        </div>
    </div>

    {{-- Include Modal Components --}}
    @include('components.modal-components')
</div>
@endsection
