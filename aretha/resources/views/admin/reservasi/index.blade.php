@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-center bg-purple-700 text-white p-4 rounded-md mb-6">
        Data Reservasi
    </h1>

    <div class="bg-white shadow-md rounded p-6">
        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="bg-purple-100 text-left">
                    <th class="border px-4 py-2">NO</th>
                    <th class="border px-4 py-2">Nama Pelanggan</th>
                    <th class="border px-4 py-2">Kontak</th>
                    <th class="border px-4 py-2">Layanan</th>
                    <th class="border px-4 py-2">Jadwal</th>
                    <th class="border px-4 py-2">Bukti Transfer</th>
                    <th class="border px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $index => $r)
                    <tr class="{{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }}">
                        <td class="border px-4 py-2">{{ $index + 1 }}</td>
                        <td class="border px-4 py-2">{{ $r->customer_name }}</td>
                        <td class="border px-4 py-2">{{ $r->customer->whatsapp ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $r->service->nama ?? '-' }}</td>
                        <td class="border px-4 py-2">
                            {{ \Carbon\Carbon::parse($r->date . ' ' . $r->time)->translatedFormat('l, d F Y H:i') }}
                        </td>
                        <td class="border px-4 py-2">
                            @if ($r->bukti_transfer)
                                <a href="{{ asset('storage/' . $r->bukti_transfer) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $r->bukti_transfer) }}" alt="Bukti Transfer" class="w-20 h-20 object-cover rounded shadow">
                                </a>
                            @else
                                <span class="text-gray-400 italic">Belum ada</span>
                            @endif
                        </td>
                        <td class="border px-4 py-2">
                            <form action="{{ route('admin.reservasi.updateStatus', $r->id) }}" method="POST" class="flex items-center space-x-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="text-sm rounded border px-2 py-1">
                                    <option value="Menunggu" {{ $r->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Dikonfirmasi" {{ $r->status == 'Dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                    <option value="Dibatalkan" {{ $r->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    <option value="Selesai" {{ $r->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-2 py-1 rounded text-sm">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
