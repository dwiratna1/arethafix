@extends('customer.layout')

@section('content')
<div class="p-6 min-h-screen bg-white">
  <h1 class="text-2xl font-bold text-center text-black-700 py-4 mb-8 border-b-2 border-purple-200">
    Form Pendaftaran Membership
  </h1>

  <div class="max-w-xl mx-auto bg-white border border-purple-100 rounded-md shadow-md p-6">
    <form action="{{ route('customer.akun.membership_register') }}" method="POST" class="space-y-5">
      @csrf

      {{-- Nama --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
        <div class="p-2 bg-gray-100 rounded text-gray-800 text-sm">{{ Auth::guard('customer')->user()->name }}</div>
        <input type="hidden" name="name" value="{{ Auth::guard('customer')->user()->name }}">
      </div>

      {{-- Nomor WhatsApp --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
        <div class="p-2 bg-gray-100 rounded text-gray-800 text-sm">{{ Auth::guard('customer')->user()->customer->whatsapp ?? '-' }}</div>
        <input type="hidden" name="whatsapp" value="{{ Auth::guard('customer')->user()->customer->whatsapp }}">
      </div>

      {{-- Syarat & Ketentuan --}}
      <div>
        <label class="inline-flex items-start text-sm text-gray-700 leading-relaxed">
          <input type="checkbox" name="agree" value="1" class="mr-2 mt-1" required>
          Saya setuju untuk menjadi member dan menerima <span class="font-semibold">syarat & ketentuan</span> yang berlaku.
        </label>
        @error('agree')
          <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      {{-- Tombol --}}
      <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-md font-semibold transition">
          Daftar Sekarang
        </button>
        <a href="{{ route('customer.akun.index') }}" class="text-gray-500 hover:underline text-sm">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
