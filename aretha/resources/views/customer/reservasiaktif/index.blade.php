@extends('customer.layout')

@section('content')
<style>
  .reservasi-card {
    background-color: #fff;
    border-radius: 8px;
    border: 1px solid #e9d5ff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    margin-bottom: 16px;
    padding: 16px 18px;
    transition: 0.3s ease;
  }

  .reservasi-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }

  .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
  }

  .card-header h4 {
    margin: 0;
    font-size: 16px;
    color: #7e3af2;
    font-weight: 600;
  }

  .badge {
    padding: 3px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
  }

  .badge-warning { background-color: #facc15; color: #333; }
  .badge-success { background-color: #16a34a; color: #fff; }
  .badge-secondary { background-color: #6b7280; color: #fff; }
  .badge-primary { background-color: #7e3af2; color: #fff; }

  .detail {
    display: none;
    margin-top: 12px;
    font-size: 14px;
    color: #333;
  }

  .detail.show {
    display: block;
    animation: fadeIn 0.3s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .btn-small {
    padding: 6px 14px;
    font-size: 13px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    margin-top: 8px;
    display: inline-block;
    font-weight: 500;
  }

  .btn-danger { background-color: #dc2626; }
  .btn-danger:hover { background-color: #b91c1c; }

  .btn-wa { background-color: #25D366; }
  .btn-wa:hover { background-color: #1ebe5a; }

  .btn-primary { background-color: #7e3af2; }
  .btn-primary:hover { background-color: #6b21a8; }

  .empty-booking {
    text-align: center;
    padding: 40px 20px;
    color: #555;
  }
</style>

<div class="p-6 min-h-screen bg-white">
  <h1 class="text-2xl font-bold text-center text-black-700 py-4 mb-8 border-b-2 border-purple-200">
    Reservasi Aktif - Aretha Beauty
  </h1>

  <div class="max-w-3xl mx-auto">
    @if ($bookings->isEmpty())
      <div class="empty-booking">
        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" alt="No booking" width="100" class="mb-4">
        <h4 class="text-lg text-gray-500 mb-2">Belum ada reservasi</h4>
        <p class="mb-4">Yuk booking layanan sekarang untuk tampil makin cantik ✨</p>
        <a href="{{ route('customer.layanan') }}" class="btn-small btn-primary">Booking Sekarang</a>
      </div>
    @endif

    @foreach ($bookings as $booking)
    <div class="reservasi-card">
      <div class="card-header" onclick="toggleDetail('detail{{ $booking->id }}')">
        <h4>💆‍♀️ {{ $booking->service->nama ?? 'Layanan Tidak Ditemukan' }}</h4>
        <span class="badge {{ $booking->dp_status === 'Belum' ? 'badge-warning' : 'badge-success' }}">
          {{ $booking->dp_status === 'Belum' ? 'Belum DP' : 'Lunas DP' }}
        </span>
      </div>

      <div id="detail{{ $booking->id }}" class="detail">
        <p><strong>ID Reservasi:</strong> #{{ $booking->id }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($booking->date)->translatedFormat('d F Y') }}</p>
        <p><strong>Jam:</strong> {{ $booking->time }}</p>
        <p><strong>Status Reservasi:</strong> <span class="badge badge-primary">{{ ucfirst($booking->status) }}</span></p>
        <p><strong>Status Member:</strong> <span class="badge {{ $isMember ? 'badge-success' : 'badge-secondary' }}">
          {{ $isMember ? 'Member Aktif' : 'Bukan Member' }}
        </span></p>

        {{-- Batalkan Reservasi --}}
        @if (strtolower($booking->status) === 'menunggu')
        <form action="{{ route('customer.booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn-small btn-danger">❌ Batalkan</button>
        </form>
        @endif

        {{-- WA Admin --}}
        @php
          $namaLayanan = $booking->service->nama ?? 'Layanan Tidak Diketahui';
          $tanggal = \Carbon\Carbon::parse($booking->date)->translatedFormat('d F Y');
          $pesanWA = urlencode("Halo Admin Aretha Beauty!\n\nSaya ingin konfirmasi reservasi:\n- Layanan: {$namaLayanan}\n- Tanggal: {$tanggal}\n- Jam: {$booking->time}\n- ID: #{$booking->id}\n\nTerima kasih!");
        @endphp
        <a href="https://wa.me/6289627466252?text={{ $pesanWA }}" target="_blank" class="btn-small btn-wa">📲 Hubungi Admin</a>
      </div>
    </div>
    @endforeach
  </div>
</div>

<script>
  function toggleDetail(id) {
    document.getElementById(id).classList.toggle('show');
  }
</script>
@endsection
