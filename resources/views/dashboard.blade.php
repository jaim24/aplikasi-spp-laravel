@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Kartu Statistik -->
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
        <div class="bg-blue-500 text-white rounded-full h-16 w-16 flex items-center justify-center text-2xl mr-4">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Total Siswa</p>
            <p class="text-2xl font-bold">120</p>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
        <div class="bg-green-500 text-white rounded-full h-16 w-16 flex items-center justify-center text-2xl mr-4">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Jumlah Guru</p>
            <p class="text-2xl font-bold">15</p>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
        <div class="bg-yellow-500 text-white rounded-full h-16 w-16 flex items-center justify-center text-2xl mr-4">
            <i class="fas fa-money-check-alt"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Pembayaran Bulan Ini</p>
            <p class="text-2xl font-bold">95%</p>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
        <div class="bg-red-500 text-white rounded-full h-16 w-16 flex items-center justify-center text-2xl mr-4">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Tunggakan</p>
            <p class="text-2xl font-bold">5 Siswa</p>
        </div>
    </div>
</div>

<!-- Grafik dan Tabel -->
<div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold mb-4">Grafik Penerimaan Siswa Baru</h3>
        <canvas id="penerimaanChart"></canvas>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold mb-4">Aktivitas Terkini</h3>
        <ul class="space-y-4">
            <li class="flex items-start">
                <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div>
                    <p class="text-gray-800">Pembayaran SPP oleh Budi</p>
                    <p class="text-gray-500 text-sm">5 menit yang lalu</p>
                </div>
            </li>
            <li class="flex items-start">
                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <p class="text-gray-800">Siswa baru "Ani" ditambahkan</p>
                    <p class="text-gray-500 text-sm">1 jam yang lalu</p>
                </div>
            </li>
        </ul>
    </div>
</div>

<script>
    // Pastikan script hanya dijalankan jika elemen canvas ada
    const chartElement = document.getElementById('penerimaanChart');
    if (chartElement) {
        const ctx = chartElement.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'],
                datasets: [{
                    label: 'Siswa Baru Diterima',
                    data: [12, 19, 3, 5, 2, 3],
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    tension: 0.4
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                responsive: true
            }
        });
    }
</script>
@endsection

