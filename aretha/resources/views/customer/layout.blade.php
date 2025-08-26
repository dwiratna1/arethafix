<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Aretha Beauty</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

  <!-- Header -->
  <header class="bg-white shadow-md p-4 md:px-10 flex justify-between items-center">
    <div class="text-purple-600 text-2xl font-bold">Aretha Beauty</div>
    <nav class="space-x-4 text-gray-700 font-medium hidden md:block">
      <a href="{{ route('customer.layanan') }}" class="hover:text-purple-600">Layanan</a>
      <a href="{{ route('customer.kontak') }}" class="hover:text-purple-600">Kontak</a>
      <a href="{{ route('customer.cari') }}" class="hover:text-purple-600">Cari</a>
      <a href="{{ route('customer.profil') }}" class="hover:text-purple-600">Profil</a>

      <form action="{{ route('customer.logout') }}" method="POST" class="inline">
        @csrf
        <button type="submit" class="text-red-500 hover:text-red-700 underline">Logout</button>
      </form>

      @guest
        <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-800">Login</a>
      @endguest
    </nav>
  </header>

  <!-- Main Layout -->
  <div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md p-6 hidden md:block">
      <nav class="space-y-4 text-gray-700 font-medium">

        <a href="{{ route('customer.dashboard') }}"
           class="flex items-center p-2 rounded-lg 
           {{ request()->routeIs('customer.dashboard') ? 'bg-purple-100 text-purple-700 font-semibold' : 'hover:bg-purple-50' }}">
          <i class="ph ph-house-simple mr-2 text-purple-500"></i> Dashboard
        </a>

        <a href="{{ route('customer.akun.index') }}"
           class="flex items-center p-2 rounded-lg 
           {{ request()->routeIs('customer.akun.index') ? 'bg-purple-100 text-purple-700 font-semibold' : 'hover:bg-purple-50' }}">
          <i class="ph ph-user-circle mr-2 text-purple-500"></i> Detail Akun
        </a>

        <a href="{{ route('customer.reservasiaktif') }}"
           class="flex items-center p-2 rounded-lg 
           {{ request()->routeIs('customer.reservasiaktif') ? 'bg-purple-100 text-purple-700 font-semibold' : 'hover:bg-purple-50' }}">
          <i class="ph ph-calendar-check mr-2 text-purple-500"></i> Reservasi Aktif
        </a>

        <a href="{{ route('customer.layanan') }}"
           class="flex items-center p-2 rounded-lg 
           {{ request()->routeIs('customer.layanan') ? 'bg-purple-100 text-purple-700 font-semibold' : 'hover:bg-purple-50' }}">
          <i class="ph ph-scissors mr-2 text-purple-500"></i> Layanan
        </a>

        <a href="{{ route('customer.history.index') }}"
           class="flex items-center p-2 rounded-lg 
           {{ request()->routeIs('customer.history.index') ? 'bg-purple-100 text-purple-700 font-semibold' : 'hover:bg-purple-50' }}">
          <i class="ph ph-clock-counter-clockwise mr-2 text-purple-500"></i> History Reservasiiii
        </a>

        @auth
          <a href="{{ route('customer.logout') }}"
             class="flex items-center p-2 rounded-lg text-red-500 hover:bg-red-100">
            <i class="ph ph-sign-out mr-2"></i> Logout
          </a>
        @endauth

        @guest
          <a href="{{ route('login') }}"
             class="flex items-center p-2 rounded-lg text-purple-600 hover:bg-purple-100">
            <i class="ph ph-sign-in mr-2"></i> Login
          </a>
        @endguest
      </nav>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-6">
      <div class="bg-white p-6 rounded-xl shadow-sm">
        @yield('content')
      </div>
    </main>
  </div>

  <!-- Footer -->
  <footer class="bg-white text-center text-sm text-gray-500 py-4 border-t">
    &copy; 2025 Aretha Beauty. All rights reserved.
  </footer>

</body>
</html>
