@extends('layouts.app')

@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-center bg-purple-700 text-white p-4 rounded mb-6">
        Edit Layanan - {{ $layanan->nama }}
    </h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <strong>Terjadi kesalahan:</strong>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1 font-medium">Nama Layanan</label>
            <input type="text" name="nama" class="w-full border rounded px-3 py-2" value="{{ old('nama', $layanan->nama) }}" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border rounded px-3 py-2" required>{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Harga</label>
            <input type="number" name="harga" class="w-full border rounded px-3 py-2" value="{{ old('harga', $layanan->harga) }}" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Tanggal</label>
            <input type="date" name="tanggal" class="w-full border rounded px-3 py-2" value="{{ old('tanggal', $layanan->tanggal) }}" required>
        </div>

        {{-- Dynamic Slots --}}
        <div>
            <label class="block mb-1 font-medium">Slot Jam (bisa lebih dari satu)</label>
            <div id="slot-container" class="space-y-2">
                @foreach ($layanan->slots as $slot)
                    <div class="flex gap-2">
                        <input type="hidden" name="slot_ids[]" value="{{ $slot->id }}">
                        <input type="time" name="slots[]" step="60" required class="border rounded px-3 py-2 w-full" value="{{ $slot->jam }}">
                        <button type="button" onclick="this.parentElement.remove()" class="bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
                    </div>
                @endforeach
            </div>
            <button type="button" onclick="tambahSlot()" class="mt-2 bg-green-500 text-white px-4 py-2 rounded">+ Tambah Slot</button>
        </div>

        <div>
            <label class="block mb-1 font-medium">Gambar Baru (Opsional)</label>
            <input type="file" name="gambar" class="w-full border rounded px-3 py-2">
            @if ($layanan->gambar)
                <p class="text-sm text-gray-500 mt-1">Gambar saat ini: 
                    <img src="{{ asset('storage/photos/' . $layanan->gambar) }}" class="w-16 mt-1">
                </p>
            @endif
        </div>

        <div>
            <label class="block mb-1 font-medium">Pilih Promo (Opsional)</label>
            <select name="promo_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Tidak ada promo --</option>
                @foreach($promos as $promo)
                    <option value="{{ $promo->id }}" {{ old('promo_id', $layanan->promo_id) == $promo->id ? 'selected' : '' }}>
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
                Update
            </button>
        </div>
    </form>
</div>

<script>
    function tambahSlot() {
        const container = document.getElementById('slot-container');
        const div = document.createElement('div');
        div.classList.add('flex', 'gap-2');
        div.innerHTML = `
            <input type="hidden" name="slot_ids[]" value="">
            <input type="time" name="slots[]" step="60" class="border rounded px-3 py-2 w-full" required>
            <button type="button" onclick="this.parentElement.remove()" class="bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
        `;
        container.appendChild(div);
    }
</script>
@endsection
