@extends('layouts.app') 

@section('content')
<div class="container py-4">
    <h2 class="text-3xl font-bold text-center text-purple-700 mb-6">Histori Layanan</h2>

    <!-- Filter Status -->
    <form method="GET" action="{{ route('admin.histori.index') }}" class="mb-6 flex justify-center">
        <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400">
            <option value="">-- Semua Status --</option>
            <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="Dikonfirmasi" {{ request('status') == 'Dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
    </form>


    @if($histories->isEmpty())
        <div class="text-center text-gray-500">Tidak ada histori layanan.</div>
    @else
        <div class="space-y-4">
            @foreach ($histories as $item)
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 hover:bg-gray-100 transition">
                    <div class="text-lg font-semibold text-gray-800">{{ $item->service->nama ?? 'Layanan Tidak Ditemukan' }}</div>
                    <div class="text-sm text-gray-600">Tanggal: {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d F Y') }}</div>
                    <div class="text-sm text-gray-600">Waktu: {{ $item->time ?? '-' }}</div>
                    <div class="text-sm text-gray-600">Status: 
                        <span class="font-medium text-gray-800">
                            {{ $item->status }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
