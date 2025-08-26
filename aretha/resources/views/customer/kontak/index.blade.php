@extends('customer.layout')

@section('content')
<div class="max-w-xl mx-auto px-6 py-10 text-center bg-white rounded-lg shadow-md mt-6">
    <img src="{{ asset('images/logo.jpg') }}" alt="Aretha Beauty Logo"
         class="mx-auto mb-6 w-32 h-auto rounded shadow">

    <h2 class="text-3xl font-extrabold text-purple-700 mb-2">Hubungi Kami</h2>
    <p class="text-gray-600 mb-6 text-sm">Silakan hubungi kami melalui kontak berikut:</p>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <ul class="space-y-4 text-gray-800 text-base">
        <li class="flex items-center justify-center gap-3">
            <i class="fas fa-envelope text-purple-600"></i>
            <a href="mailto:support@arethabeauty.com" target="_blank" class="hover:underline font-medium">
                support@arethabeauty.com
            </a>
        </li>

        <li class="flex items-center justify-center gap-3">
            <i class="fab fa-whatsapp text-green-600"></i>
            <a href="https://wa.me/6289627466252?text={{ urlencode('Halo, saya ingin bertanya tentang layanan Aretha Beauty.') }}" target="_blank" class="hover:underline font-medium">
                Chat via WhatsApp
            </a>
        </li>

        <li class="flex items-center justify-center gap-3">
            <i class="fab fa-instagram text-purple-600"></i>
            <a href="https://www.instagram.com/edw.dian/" target="_blank" class="hover:underline font-medium">
                @arethabeauty
            </a>
        </li>
    </ul>
</div>
@endsection
