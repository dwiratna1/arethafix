@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-center bg-purple-700 text-white p-4 rounded-md mb-6">
        Laporan Reservasi
    </h1>

    <!-- Tombol Export -->
    <div class="flex justify-end space-x-2 mb-4">
        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Export Excel</button>
        <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Export PDF</button>
    </div>

    <!-- Rekap Harian -->
    <div class="bg-white shadow-md rounded p-4 mb-6">
        <h2 class="text-lg font-bold text-purple-700 mb-2">Rekap Harian (01 Mei 2025)</h2>
        <p>Total Reservasi: <strong>5</strong></p>
        <p>Selesai: <strong>4</strong></p>
        <p>Dibatalkan: <strong>1</strong></p>
        <p>Total Pendapatan: <strong>Rp 850.000</strong></p>
    </div>

    <!-- Rekap Mingguan -->
    <div class="bg-white shadow-md rounded p-4 mb-6">
        <h2 class="text-lg font-bold text-purple-700 mb-2">Rekap Mingguan (28 Apr - 04 Mei 2025)</h2>
        <p>Total Reservasi: <strong>22</strong></p>
        <p>Selesai: <strong>18</strong></p>
        <p>Dibatalkan: <strong>4</strong></p>
        <p>Total Pendapatan: <strong>Rp 4.200.000</strong></p>
    </div>

    <!-- Rekap Bulanan -->
    <div class="bg-white shadow-md rounded p-4 mb-6">
        <h2 class="text-lg font-bold text-purple-700 mb-2">Rekap Bulanan (Mei 2025)</h2>
        <p>Total Reservasi: <strong>90</strong></p>
        <p>Selesai: <strong>80</strong></p>
        <p>Dibatalkan: <strong>10</strong></p>
        <p>Total Pendapatan: <strong>Rp 17.600.000</strong></p>
    </div>
</div>
@endsection
