@extends('layouts.mahasiswa')

@section('title', 'Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Welcome Section -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-16 w-16">
                        @if(Auth::user()->avatar)
                            <img class="h-16 w-16 rounded-full object-cover" src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
                        @else
                            <div class="h-16 w-16 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 text-2xl font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div class="ml-6">
                        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h2>
                        @if(Auth::user()->mahasiswa)
                            <p class="text-gray-600">{{ Auth::user()->mahasiswa->nim }} - {{ Auth::user()->mahasiswa->programStudi?->nama ?? '-' }}</p>
                        @else
                            <p class="text-gray-600">Data akademik belum tersedia</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- KRS Card -->
            <a href="{{ route('mahasiswa.krs.index') }}" class="block p-6 bg-white rounded-lg border border-gray-200 shadow-md hover:bg-gray-50 transition duration-150">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Kartu Rencana Studi (KRS)</h5>
                <p class="font-normal text-gray-700">Kelola mata kuliah yang Anda ambil semester ini. Tambah atau hapus mata kuliah.</p>
                <div class="mt-4 inline-flex items-center text-indigo-600 font-semibold">
                    Akses KRS &rarr;
                </div>
            </a>

            <!-- Profile Card -->
            <a href="{{ route('mahasiswa.profile.edit') }}" class="block p-6 bg-white rounded-lg border border-gray-200 shadow-md hover:bg-gray-50 transition duration-150">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Profil Saya</h5>
                <p class="font-normal text-gray-700">Update informasi profil, ganti password, dan upload foto profil.</p>
                <div class="mt-4 inline-flex items-center text-indigo-600 font-semibold">
                    Edit Profil &rarr;
                </div>
            </a>
        </div>
        
        <!-- Academic Summary -->
        <!-- Charts Section -->
        @if(isset($ipkHistory) && count($ipkHistory) > 0)
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- IPK/IPS Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Grafik IPS & IPK</h3>
                    <div class="relative h-64 w-full">
                        <canvas id="ipkChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- SKS Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Grafik SKS per Semester</h3>
                    <div class="relative h-64 w-full">
                        <canvas id="sksChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart.js Library -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const historyData = @json($ipkHistory);
                
                const labels = historyData.map(item => `Sem ${item.semester} (${item.tahun_akademik})`);
                const ipsData = historyData.map(item => item.ips);
                const ipkData = historyData.map(item => item.ipk);
                const sksData = historyData.map(item => item.sks_semester);

                // Chart 1: IPS & IPK
                const ipkCtx = document.getElementById('ipkChart').getContext('2d');
                new Chart(ipkCtx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'IPS',
                                data: ipsData,
                                borderColor: 'rgb(99, 102, 241)', // Indigo 500
                                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                                tension: 0.3,
                                fill: true
                            },
                            {
                                label: 'IPK',
                                data: ipkData,
                                borderColor: 'rgb(16, 185, 129)', // Emerald 500
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                tension: 0.3,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 4.0,
                                ticks: {
                                    stepSize: 0.5
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });

                // Chart 2: SKS
                const sksCtx = document.getElementById('sksChart').getContext('2d');
                new Chart(sksCtx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'SKS Diambil',
                            data: sksData,
                            backgroundColor: 'rgba(249, 115, 22, 0.7)', // Orange 500
                            borderColor: 'rgb(249, 115, 22)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 2
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            });
        </script>
        @endif
        
        @if(Auth::user()->mahasiswa)
        <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Ringkasan Akademik</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 bg-indigo-50 rounded-lg">
                        <p class="text-sm text-gray-600">Fakultas</p>
                        <p class="font-bold text-gray-800">{{ Auth::user()->mahasiswa->fakultas?->nama ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-indigo-50 rounded-lg">
                        <p class="text-sm text-gray-600">Angkatan</p>
                        <p class="font-bold text-gray-800">{{ Auth::user()->mahasiswa->angkatan }}</p>
                    </div>
                    <div class="p-4 bg-indigo-50 rounded-lg">
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">{{ ucfirst(Auth::user()->mahasiswa->status) }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

