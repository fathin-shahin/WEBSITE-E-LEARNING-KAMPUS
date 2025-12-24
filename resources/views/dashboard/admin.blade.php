@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Selamat Datang, Administrator!</h2>
            <p class="text-gray-600 mb-6">Anda login sebagai <span class="font-semibold">Admin</span></p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">Total Mahasiswa</h3>
                    <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Mahasiswa::count() }}</p>
                    <a href="{{ route('mahasiswa.index') }}" class="text-sm text-blue-600 hover:text-blue-800 mt-2 inline-block">Kelola Mahasiswa →</a>
                </div>
                <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                    <h3 class="text-lg font-semibold text-green-900 mb-2">Total Dosen</h3>
                    <p class="text-3xl font-bold text-green-600">{{ \App\Models\Dosen::count() }}</p>
                    <a href="{{ route('dosen.index') }}" class="text-sm text-green-600 hover:text-green-800 mt-2 inline-block">Kelola Dosen →</a>
                </div>
                <div class="bg-purple-50 p-6 rounded-lg border border-purple-200">
                    <h3 class="text-lg font-semibold text-purple-900 mb-2">Total Mata Kuliah</h3>
                    <p class="text-3xl font-bold text-purple-600">{{ \App\Models\MataKuliah::count() }}</p>
                    <a href="{{ route('mata-kuliah.index') }}" class="text-sm text-purple-600 hover:text-purple-800 mt-2 inline-block">Kelola Mata Kuliah →</a>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="mt-8 bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribusi Mahasiswa per Program Studi</h3>
                <div class="w-full" style="height: 400px;">
                    <canvas id="studentChart"></canvas>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Menu Manajemen</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('mahasiswa.index') }}" class="block p-4 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                        <h4 class="font-semibold text-gray-900">Kelola Mahasiswa</h4>
                        <p class="text-sm text-gray-600 mt-1">Tambah, edit, dan hapus data mahasiswa</p>
                    </a>
                    <a href="{{ route('dosen.index') }}" class="block p-4 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                        <h4 class="font-semibold text-gray-900">Kelola Dosen</h4>
                        <p class="text-sm text-gray-600 mt-1">Tambah, edit, dan hapus data dosen</p>
                    </a>
                    <a href="{{ route('mata-kuliah.index') }}" class="block p-4 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                        <h4 class="font-semibold text-gray-900">Kelola Mata Kuliah</h4>
                        <p class="text-sm text-gray-600 mt-1">Tambah, edit, dan hapus data mata kuliah</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Get data from Laravel
    @php
        $studentData = \App\Models\Mahasiswa::join('program_studi', 'mahasiswa.program_studi_id', '=', 'program_studi.id')
            ->select('program_studi.nama as program_studi', \DB::raw('count(*) as total'))
            ->groupBy('program_studi.nama')
            ->get();
    @endphp
    const studentData = @json($studentData);
    
    // Prepare chart data
    const labels = studentData.map(item => item.program_studi);
    const data = studentData.map(item => item.total);
    
    // Create chart
    const ctx = document.getElementById('studentChart').getContext('2d');
    const studentChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: data,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.7)',
                    'rgba(16, 185, 129, 0.7)',
                    'rgba(139, 92, 246, 0.7)',
                    'rgba(245, 158, 11, 0.7)',
                    'rgba(239, 68, 68, 0.7)',
                    'rgba(236, 72, 153, 0.7)',
                ],
                borderColor: [
                    'rgba(59, 130, 246, 1)',
                    'rgba(16, 185, 129, 1)',
                    'rgba(139, 92, 246, 1)',
                    'rgba(245, 158, 11, 1)',
                    'rgba(239, 68, 68, 1)',
                    'rgba(236, 72, 153, 1)',
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                title: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endsection

