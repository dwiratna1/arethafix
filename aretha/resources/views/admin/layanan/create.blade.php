@extends('layouts.app')

@section('content')
<div class="p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-center bg-purple-700 text-white p-4 rounded mb-6">
        Tambah Layanan Baru
    </h1>

    <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf

        <div>
            <label class="block mb-1 font-medium">Nama Layanan</label>
            <input type="text" name="nama" class="w-full border rounded px-3 py-2" value="{{ old('nama') }}" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border rounded px-3 py-2" required>{{ old('deskripsi') }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Harga</label>
            <input type="number" name="harga" class="w-full border rounded px-3 py-2" value="{{ old('harga') }}" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Tanggal</label>
            <input type="date" name="tanggal" class="w-full border rounded px-3 py-2" value="{{ old('tanggal') }}" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Slot Jam (bisa lebih dari satu)</label>
            <div id="slot-container" class="space-y-2">
                <div class="flex space-x-2">
                    <input type="time" name="slots[]" class="w-full border rounded px-3 py-2" required>
                    <button type="button" onclick="addSlot()" class="bg-green-500 text-white px-3 py-1 rounded">+</button>
                </div>
            </div>
        </div>

        <div>
            <label class="block mb-1 font-medium">Gambar</label>
            <input type="file" name="gambar" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block mb-1 font-medium">Pilih Promo (Opsional)</label>
            <select name="promo_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Tidak ada promo --</option>
                @foreach($promos as $promo)
                    <option value="{{ $promo->id }}" {{ old('promo_id') == $promo->id ? 'selected' : '' }}>
                        {{ $promo->nama_promo }} - {{ $promo->diskon }}%
                        @if($promo->hanya_member) (Member) @endif
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-between items-center mt-4">
            <a href="{{ route('admin.layanan.index') }}" class="text-purple-700 hover:underline text-sm">
                ← Kembali
            </a>
            <button type="submit" class="bg-purple-700 text-white px-5 py-2 rounded hover:bg-purple-800">
                Simpan
            </button>
        </div>
    </form>
</div>

{{-- Tambah slot dinamis --}}
<script>
    function addSlot() {
        const container = document.getElementById('slot-container');
        const div = document.createElement('div');
        div.classList.add('flex', 'space-x-2');

        div.innerHTML = `
            <input type="time" name="slots[]" class="w-full border rounded px-3 py-2" required>
            <button type="button" onclick="this.parentElement.remove()" class="bg-red-500 text-white px-3 py-1 rounded">-</button>
        `;

        container.appendChild(div);
    }
</script>
@endsection
