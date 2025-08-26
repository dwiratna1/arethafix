@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-center bg-purple-700 text-white p-4 rounded-md mb-6">
        Pengaturan Akun
    </h1>

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="bg-white shadow-md rounded p-6 space-y-4">
        @csrf

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="text-lg font-bold text-purple-700">Profil Admin</h2>

        <div>
            <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Ubah Kata Sandi</label>
            <input type="password" name="password" placeholder="Masukkan kata sandi baru"
                   class="w-full border border-gray-300 rounded px-3 py-2">
            <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah kata sandi</p>
        </div>

        <div>
            <button type="submit"
                    class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
