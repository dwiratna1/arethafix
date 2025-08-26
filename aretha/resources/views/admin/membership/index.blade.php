@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-center bg-purple-700 text-white py-4 rounded-md mb-6 shadow-lg">
         Manajemen Membership - Aretha Beauty
    </h1>
    {{-- 3. Pelanggan dari Form Membership --}}
    <div class="bg-white shadow-md rounded-xl p-6 mt-10">
        <h2 class="text-xl font-bold text-purple-700 mb-4">Pelanggan dari Form Membership</h2>
        <table class="min-w-full border text-left">
            <thead class="bg-purple-100 text-purple-700">
                <tr>
                    <th class="py-2 px-4 border">Nama</th>
                    <th class="py-2 px-4 border">No. WhatsApp</th>
                    <th class="py-2 px-4 border">Kode Membership</th>
                    <th class="py-2 px-4 border">Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customermemberships as $member)
                    <tr class="hover:bg-purple-50">
                        <td class="py-2 px-4 border">{{ $member->name }}</td>
                        <td class="py-2 px-4 border">{{ $member->whatsapp }}</td>
                        <td class="py-2 px-4 border">{{ $member->member_code }}</td>
                        <td class="py-2 px-4 border">{{ $member->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">Belum ada pelanggan dari form membership.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection