<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Jadwal Pembayaran Kucing - PawPal</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <link rel="stylesheet" href="{{ asset('public/css/pembayaran2.css') }}" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
</head>
<body class="min-h-screen bg-[var(--pp-light)] text-[var(--pp-dark)]">
<div class="flex">
    <!-- Sidebar -->
    <aside class="w-60 min-h-screen bg-white/80 backdrop-blur-md border-r border-black/5 p-4 flex flex-col gap-6 sticky top-0">
      <div class="flex items-center gap-2">
        <img src="{{ asset('asset/logo.jpg') }}" alt="Logo PawPal" class="w-10 h-10 object-contain" />
        <span class="pawpal-title">PawPal</span>
      </div>
      <nav class="flex-1">
        <ul class="space-y-2 text-sm">
          <li>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl bg-[var(--pp-card)] font-medium">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v10h-5V14H11v7H6V11H3l9-8z"/></svg>
              Beranda
            </a>
          </li>
          <li><a href="{{ route('admin_kucing.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-8-5.686-8-11a5 5 0 019-3 5 5 0 019 3c0 5.314-8 11-8 11z"/></svg>Kucing</a></li>
          <li><a href="{{ route('admin.pemilik') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-5.33 0-8 3.333-8 6v2h16v-2c0-2.667-2.67-6-8-6z"/></svg>Pemilik</a></li>
          <li><a href="{{ route('admin.pembayaran') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M2 6h20v12H2V6zm2 2v2h16V8H4z"/></svg>Pembayaran</a></li>
        </ul>
      </nav>
      <div class="text-xs text-black/60">© PawPal</div>
    </aside>

    <!-- Content -->
    <main class="flex-1 min-h-screen">
      <!-- Topbar -->
      <header class="h-16 bg-white/80 backdrop-blur-md border-b border-black/5 flex items-center justify-end px-6 sticky top-0 z-20">
        <a href="#" class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full border border-black/20 grid place-items-center">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6v2h-16v-2z"/></svg>
          </div>
          <span class="font-medium">Akun Saya</span>
        </a>
      </header>

      <!-- Main Content -->
      <section>
        <h1 class="text-2xl font-bold mb-2">Jadwal Pembayaran Kucing</h1>
        <p class="text-lg mb-6">Kelola pembayaran dan transaksi</p>

        <!-- Statistics -->
        <div class="grid grid-cols-5 gap-4 mb-6">
          <div class="bg-white rounded-lg shadow p-4">
            <p class="text-xs">Total Pendapatan</p>
            <p class="font-bold text-lg"></p>
            <p class="text-xs text-green-600">+15%</p>
          </div>
          <div class="bg-white rounded-lg shadow p-4">
            <p class="text-xs">Pembayaran Pending</p>
            <p class="font-bold text-lg"></p>
            <p class="text-xs">3 transaksi</p>
          </div>
          <div class="bg-white rounded-lg shadow p-4">
            <p class="text-xs">Bulan Ini</p>
            <p class="font-bold text-lg"></p>
            <p class="text-xs">3 transaksi</p>
          </div>
          <div class="bg-white rounded-lg shadow p-4">
            <p class="text-xs">Sudah Dikembalikan</p>
            <p class="font-bold text-lg"></p>
            <p class="text-xs"></p>
          </div>
          <div class="bg-white rounded-lg shadow p-4">
            <p class="text-xs">Belum Dikembalikan</p>
            <p class="font-bold text-lg"></p>
            <p class="text-xs"></p>
          </div>
        </div>

        <!-- Search -->
        <div class="mb-4 flex gap-4">
          <input type="text" placeholder="Cari pembayaran..." class="flex-1 rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600" />
          <form action="{{ route('admin.markAllPendingAsPaid') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600" onclick="return confirm('Apakah Anda yakin ingin menandai semua pembayaran pending sebagai lunas?')">Tandai Semua Pending Lunas</button>
          </form>
        </div>

</body>
</html>
