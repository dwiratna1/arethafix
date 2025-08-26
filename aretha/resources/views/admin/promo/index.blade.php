@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6">
    <h1 class="text-2xl font-bold text-center bg-purple-700 text-white p-4 rounded-md mb-6 shadow">
        Manajemen Promo - Aretha Beauty
    </h1>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Daftar Promo --}}
    <div class="space-y-4 mb-8">
        @forelse($promos as $promo)
        <div class="bg-white p-4 rounded-lg shadow-md">
            <h2 class="text-lg font-semibold text-purple-700">{{ $promo->nama_promo }}</h2>
            <p class="text-gray-800">{{ $promo->deskripsi }}</p>
            <p class="text-sm text-gray-700">Diskon: {{ $promo->diskon }}%</p>
            @if($promo->hanya_member)
                <p class="text-xs inline-block bg-yellow-300 text-black px-2 py-1 rounded">Khusus Member</p>
            @endif
            <p class="text-sm text-gray-500 mt-1">Berakhir: {{ \Carbon\Carbon::parse($promo->tanggal_berakhir)->translatedFormat('d F Y') }}</p>
            
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('admin.promo.show', $promo->id) }}" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded text-sm">Lihat Detail</a>
                <a href="{{ route('admin.promo.edit', $promo->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">Edit</a>
                <form action="{{ route('admin.promo.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-center">Belum ada promo yang tersedia.</p>
        @endforelse
    </div>

    <a href="{{ route('admin.promo.create') }}" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded mb-6 inline-block">
        + Tambah Promo Baru
    </a>
</div>
@endsection
