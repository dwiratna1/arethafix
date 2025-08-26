@extends('customer.layout')

@section('content')
<div class="p-6 min-h-screen bg-white">
    <h1 class="text-2xl font-bold text-center text-black-700 py-4 mb-8 border-b-2 border-purple-200">
        Detail Akun - Aretha Beauty
    </h1>

    <div class="max-w-3xl mx-auto bg-white border border-purple-100 rounded-md shadow-md p-6">
        {{-- Foto Profil (optional) --}}
        {{-- 
        <div class="flex justify-center mb-6">
            @if ($customer->photo)
                <img src="{{ asset('storage/'.$customer->photo) }}"
                     class="w-32 h-32 rounded-full object-cover border-4 border-purple-200 shadow-sm">
            @else
                <img src="{{ asset('img/profile.png') }}"
                     class="w-32 h-32 rounded-full object-cover border-4 border-purple-200 shadow-sm">
            @endif
        </div> 
        --}}

        <div class="space-y-4 text-gray-800">
            <div>
                <label class="font-medium text-gray-700">Nama</label>
                <p>{{ $customer->name }}</p>
            </div>

            <div>
                <label class="font-medium text-gray-700">Email</label>
                <p>{{ $customer->user->email ?? '-' }}</p>
            </div>

            <div>
                <label class="font-medium text-gray-700">Nomor WhatsApp</label>
                <p>{{ $customer->whatsapp ?? '-' }}</p>
            </div>

            <div>
                <label class="font-medium text-gray-700">Status Membership</label>
                <p class="font-semibold {{ $membership ? 'text-green-600' : 'text-red-500' }}">
                    {{ $membership ? 'Member' : 'Belum Member' }}
                </p>
            </div>

            @if ($membership)
                <div>
                    <label class="font-medium text-gray-700">Kode Member</label>
                    <p>{{ $membership->member_code ?? '-' }}</p>
                </div>

                <div>
                    <label class="font-medium text-gray-700">Masa Berlaku Membership</label>
                    <p>{{ $membership->expired_at ? $membership->expired_at->format('d-m-Y') : '-' }}</p>
                </div>
            @endif
        </div>

        <div class="mt-6 text-center">
            @if (!$membership)
                <a href="{{ route('customer.akun.membership_form') }}"
                   class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-md font-semibold transition">
                    + Daftar Membership
                </a>
            @else
                <button class="bg-gray-300 text-gray-600 px-5 py-2 rounded-md font-semibold cursor-not-allowed" disabled>
                    ✅ Sudah Terdaftar Member
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
