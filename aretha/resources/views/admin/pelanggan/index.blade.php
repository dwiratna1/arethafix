@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-center bg-purple-700 text-white py-4 rounded-md mb-6 shadow-lg">
         Daftar Pelanggan
    </h1>

    <div class="bg-white shadow-xl rounded-lg p-6 overflow-x-auto">
        <table class="min-w-full table-auto border-collapse border border-purple-200">
            <thead>
                <tr class="bg-purple-100 text-purple-900 text-left">
                    <th class="border px-4 py-2">No.</th>
                    <th class="border px-4 py-2">Nama</th>
                    <th class="border px-4 py-2">Email</th>
                    <th class="border px-4 py-2">No. WhatsApp</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggan as $index => $p)
                    <tr class="{{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }} hover:bg-purple-50 transition">
                        <td class="border px-4 py-2">{{ $index + 1 }}</td>
                        <td class="border px-4 py-2">{{ $p->name }}</td>
                        <td class="border px-4 py-2">{{ $p->user->email ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $p->whatsapp ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">Belum ada pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

