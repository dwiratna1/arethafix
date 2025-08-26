@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 max-w-2xl mx-auto">
    <h1 class="text-xl md:text-2xl font-bold text-center bg-purple-700 text-white p-3 md:p-4 rounded-md mb-6 shadow">
        Edit Promo - {{ $promo->nama_promo }}
    </h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('admin.promo.update', $promo->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Nama Promo</label>
                <input type="text" name="nama_promo" class="w-full border border-gray-300 rounded px-3 py-2"
                    value="{{ old('nama_promo', $promo->nama_promo) }}" required>
                @error('nama_promo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border border-gray-300 rounded px-3 py-2" required>{{ old('deskripsi', $promo->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Diskon (%)</label>
                <input type="number" name="diskon" min="1" max="100" class="w-full border border-gray-300 rounded px-3 py-2"
                    value="{{ old('diskon', $promo->diskon) }}" required>
                @error('diskon')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="hidden" name="hanya_member" value="0">
                    <input type="checkbox" name="hanya_member" value="1" class="mr-2"
                        {{ old('hanya_member', $promo->hanya_member) ? 'checked' : '' }}>
                    <span class="text-sm">Hanya untuk member</span>
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Berakhir</label>
                <input type="date" name="tanggal_berakhir" class="w-full border border-gray-300 rounded px-3 py-2"
                    value="{{ old('tanggal_berakhir', $promo->tanggal_berakhir) }}" required>
                @error('tanggal_berakhir')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between">
                <a href="{{ route('admin.promo.index') }}" class="text-purple-700 hover:underline text-sm">← Kembali ke daftar promo</a>
                <button type="submit" class="bg-purple-700 hover:bg-purple-800 text-white px-5 py-2 rounded transition">
                    Update Promo
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
