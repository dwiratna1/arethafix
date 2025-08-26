@extends('customer.layout')

@section('content')
@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::guard('customer')->user();
    $isMember = $user && $user->customer && $user->customer->is_member;
@endphp

<div class="p-6 min-h-screen bg-white">
    <h1 class="text-2xl font-bold text-center text-black-700 py-4 mb-8 border-b-2 border-purple-200">
        Pilih Layanan - Aretha Beauty
    </h1>

    <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($layanan as $item)
            @php
                $hargaAsli = $item->harga;
                $adaPromo = $item->promo && ($item->promo->hanya_member ? $isMember : true);
                $hargaPromo = $adaPromo ? ($hargaAsli - ($hargaAsli * $item->promo->diskon / 100)) : null;
            @endphp

            <div class="border border-purple-100 rounded-md shadow-md bg-white overflow-hidden hover:shadow-lg transition">
                <img src="{{ asset('storage/photos/' . $item->gambar) }}" alt="{{ $item->nama }}" class="w-full h-40 object-cover">

                <div class="p-4 text-gray-800 space-y-2">
                    <h3 class="text-lg font-semibold text-purple-800">{{ $item->nama }}</h3>

                    {{-- Harga --}}
                    @if($adaPromo)
                        <div class="flex items-center gap-2 text-base">
                            <span class="line-through text-gray-400 text-sm">Rp {{ number_format($hargaAsli, 0, ',', '.') }}</span>
                            <span class="text-purple-700 font-bold">Rp {{ number_format($hargaPromo, 0, ',', '.') }}</span>
                        </div>
                    @else
                        <div class="text-gray-800 font-semibold text-base">Rp {{ number_format($hargaAsli, 0, ',', '.') }}</div>
                    @endif

                    {{-- Promo --}}
                    @if($item->promo)
                        @if($item->promo->hanya_member)
                            <div class="inline-block text-[12px] font-medium px-2 py-0.5 rounded
                                {{ $isMember ? 'bg-purple-100 text-purple-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $isMember ? 'Diskon Member ' . $item->promo->diskon . '%' : 'Promo Khusus Member' }}
                            </div>
                        @else
                            <div class="inline-block text-[12px] bg-purple-100 text-purple-800 font-medium px-2 py-0.5 rounded">
                                Diskon {{ $item->promo->diskon }}%
                            </div>
                        @endif
                    @else
                        <div class="inline-block text-[12px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded">
                            Tidak ada promo
                        </div>
                    @endif

                    <p class="text-sm text-gray-600 leading-relaxed">{{ $item->deskripsi }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-10 text-center">
        <a href="{{ route('customer.booking.create') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-md font-semibold transition">
            🛍️ Booking Sekarang
        </a>
    </div>
</div>
@endsection
