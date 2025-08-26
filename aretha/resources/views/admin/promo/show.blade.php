@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-purple-700 mb-4">Detail Promo</h1>

        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Nama Promo:</h2>
            <p class="text-gray-700">{{ $promo->nama_promo }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Deskripsi:</h2>
            <p class="text-gray-700">{{ $promo->deskripsi }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Tanggal Berakhir:</h2>
            <p class="text-gray-700">{{ \Carbon\Carbon::parse($promo->tanggal_berakhir)->translatedFormat('d F Y') }}</p>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('admin.promo.index') }}" class="text-purple-700 hover:underline">← Kembali</a>
            <a href="{{ route('admin.promo.edit', $promo->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit Promo</a>
        </div>
    </div>
</div>
@endsection
