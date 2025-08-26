@extends('layouts.app')

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Edit Membership</h1>

        <form action="{{ route('membership.update', $membership->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="block">Nama:</label>
                <input type="text" id="nama" name="nama" class="w-full border p-2" value="{{ $membership->nama }}" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="block">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" class="w-full border p-2">{{ $membership->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="harga" class="block">Harga:</label>
                <input type="number" id="harga" name="harga" class="w-full border p-2" value="{{ $membership->harga }}" required>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div>
@endsection
