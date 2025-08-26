@extends('customer.layout')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h2 class="text-3xl font-extrabold text-purple-700 mb-8 text-center">Edit Profil</h2>

    <form method="POST" action="{{ route('customer.profil.update', $customer->id) }}" enctype="multipart/form-data"
          class="bg-white p-6 rounded-xl shadow-md space-y-6">
        @csrf
        @method('PATCH')

        {{-- Foto Profil (opsional - aktifkan kalau ingin pakai upload foto) --}}
        {{-- 
        <div class="text-center">
            <div class="mb-4">
                @if ($customer->photo)
                    <img src="{{ asset('storage/'.$customer->photo) }}" class="w-36 h-36 rounded-full object-cover border-4 border-purple-300 mx-auto shadow">
                @else
                    <img src="{{ asset('img/profile.png') }}" class="w-36 h-36 rounded-full object-cover border-4 border-purple-300 mx-auto shadow">
                @endif
            </div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto</label>
            <input type="file" name="photo"
                   class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                          file:rounded-lg file:border-0 file:text-sm file:font-semibold
                          file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200"/>
        </div> 
        --}}

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Nama --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" id="name" name="name" value="{{ $customer->name }}"
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-purple-500 focus:border-purple-500">
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ $user->email }}"
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-purple-500 focus:border-purple-500">
            </div>

            {{-- WhatsApp --}}
            <div class="md:col-span-2">
                <label for="whatsapp" class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $customer->whatsapp) }}" 
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-purple-500 focus:border-purple-500">
            </div>

            {{-- Password Lama --}}
            <div class="md:col-span-2 border-t pt-6">
                <h3 class="font-semibold text-gray-700 mb-2">Ubah Password (Opsional)</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="old_password" class="block text-sm font-medium text-gray-700 mb-1">Password Lama</label>
                        <input type="password" id="old_password" name="old_password"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-purple-500 focus:border-purple-500">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                        <input type="password" id="password" name="password"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-purple-500 focus:border-purple-500">
                    </div>

                    <div class="md:col-span-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-purple-500 focus:border-purple-500">
                    </div>
                </div>
            </div>

            {{-- Tombol Simpan --}}
            <div class="md:col-span-2 flex justify-end pt-4">
                <button type="submit"
                        class="inline-flex items-center px-6 py-2 bg-purple-700 text-white rounded-lg hover:bg-purple-800 transition shadow">
                    💾 Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
