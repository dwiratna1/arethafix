@extends('layouts.app')

@section('content')

<div class="p-6">
    <h1 class="text-2xl font-bold text-center bg-purple-700 text-white p-4 rounded-md mb-6">
        Manajemen Layanan - Aretha Beauty
    </h1>

    <a href="{{ route('admin.layanan.create') }}" class="bg-purple-700 text-white px-4 py-2 rounded mb-4 inline-block">
        Tambah Layanan
    </a>

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-purple-100">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Gambar</th>
                <th class="border px-4 py-2">Harga</th>
                <th class="border px-4 py-2">Promo</th>
                <th class="border px-4 py-2">Slot Tersedia</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($layanans as $layanan)
            <tr>
                <td class="border px-4 py-2">{{ $layanan->id }}</td>
                <td class="border px-4 py-2">{{ $layanan->nama }}</td>
                <td class="border px-4 py-2">
                    @if($layanan->gambar)
                        <img src="{{ asset('storage/photos/' . $layanan->gambar) }}" alt="gambar" class="w-16">
                    @else
                        <span class="text-sm text-gray-500 italic">Tidak ada</span>
                    @endif
                </td>
                <td class="border px-4 py-2">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>

                {{-- Kolom Promo --}}
                <td class="border px-4 py-2">
                    @if($layanan->promo)
                        <div>
                            <span class="font-semibold">{{ $layanan->promo->nama_promo }}</span>
                            - {{ $layanan->promo->diskon }}%
                            @if($layanan->promo->hanya_member)
                                <span class="text-xs bg-yellow-300 text-black px-2 py-1 rounded ml-1">Khusus Member</span>
                            @endif
                        </div>
                    @else
                        <span class="text-sm text-gray-500 italic">Tidak ada</span>
                    @endif
                </td>

                {{-- Kolom Slot --}}
                <td class="border px-4 py-2">
                    @if($layanan->slots->count())
                        <ul class="text-sm text-gray-800 space-y-1">
                            @foreach($layanan->slots as $slot)
                                <li>
                                    {{ \Carbon\Carbon::parse($slot->tanggal)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($slot->jam)->format('H:i') }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-sm text-gray-500 italic">Tidak ada slot</span>
                    @endif
                </td>

                <td class="border px-4 py-2">
                    <a href="{{ route('admin.layanan.edit', $layanan->id) }}" class="bg-purple-600 text-white px-3 py-1 rounded mr-2">Edit</a>
                    <form action="{{ route('admin.layanan.destroy', $layanan->id) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin hapus layanan ini?')" class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
