@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6">
    <h1 class="text-2xl font-bold text-purple-700 mb-4">Tambah Promo Baru</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.promo.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Promo</label>
            <input type="text" name="nama_promo" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Masukkan nama promo" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Masukkan deskripsi promo" required></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Diskon (%)</label>
            <input type="number" name="diskon" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Misal: 10" min="1" max="100" required>
        </div>
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="hanya_member" value="1" {{ old('hanya_member') ? 'checked' : '' }}>
                <span class="text-sm">Hanya untuk member</span>
            </label>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Tanggal Berakhir</label>
            <input type="date" name="tanggal_berakhir" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>
        <div class="flex justify-between items-center">
            <a href="{{ route('admin.promo.index') }}" class="text-purple-700 hover:underline text-sm">← Kembali</a>
            <button type="submit" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection
