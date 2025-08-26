@extends('layouts.app') 

@section('content')
<div class="px-6 py-8 bg-gray-50 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Admin - Aretha Beauty</h2>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button 
                type="submit" 
                class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg shadow-sm transition"
                onclick="return confirm('Apakah Anda yakin ingin logout?')"
            >
                Logout
            </button>
        </form>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl shadow-md p-4">
            <p class="text-sm text-gray-500">Reservasi Hari Ini</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $jumlahReservasiHariIni }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-md p-4">
            <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-md p-4">
            <p class="text-sm text-gray-500">Total Pelanggan</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalPelanggan }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-md p-4">
            <p class="text-sm text-gray-500">Layanan Favorit</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $layananFavorit ?? '-' }}</p>
        </div>
    </div>

    {{-- Filter Periode --}}
    <div class="flex justify-end mb-4">
        <form method="GET">
            <label class="mr-2 text-gray-600 font-medium">Periode:</label>
            <select name="periode" onchange="this.form.submit()" class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                <option value="mingguan" {{ $periode == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                <option value="bulanan" {{ $periode == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                <option value="tahunan" {{ $periode == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
            </select>
        </form>
    </div>

    {{-- Grafik Pendapatan --}}
    <div class="bg-white rounded-2xl shadow-md p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Grafik Pendapatan</h3>
        <canvas id="pendapatanChart"></canvas>
    </div>

    {{-- Grafik Reservasi --}}
    <div class="bg-white rounded-2xl shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Jumlah Reservasi</h3>
        <canvas id="reservasiChart"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labelPendapatan = @json($labelPendapatan);
    const dataPendapatan = @json($dataPendapatan);
    const labelReservasi = @json($labelReservasi);
    const dataReservasi = @json($dataReservasi);

    new Chart(document.getElementById('pendapatanChart'), {
        type: 'line',
        data: {
            labels: labelPendapatan,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: dataPendapatan,
                backgroundColor: 'rgba(234, 179, 8, 0.1)', // emas muda
                borderColor: '#eab308', // emas
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#eab308'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    new Chart(document.getElementById('reservasiChart'), {
        type: 'bar',
        data: {
            labels: labelReservasi,
            datasets: [{
                label: 'Jumlah Reservasi',
                data: dataReservasi,
                backgroundColor: '#a855f7',
                borderRadius: 8,
                barThickness: 30
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0
                }
            }
        }
    });
</script>
@endsection
