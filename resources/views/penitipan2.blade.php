<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mulai Penitipan Kucing - PawPal</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/penitipan2.css') }}">
</head>
<body class="bg-[#f6f0ff]">
<div class="flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-60 bg-white flex flex-col p-5 border-r border-gray-200">
    <div class="flex items-center gap-2 mb-6">
      <img src="{{ asset('asset/logo.jpg') }}" alt="Logo PawPal" class="w-12 h-12 rounded-full object-cover">
      <span class="text-xl font-bold text-purple-600">PawPal</span>
    </div>
    <nav class="flex-1 space-y-2">
      <a href="{{ route('beranda') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-purple-100">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3l9 8h-3v10h-5V14H11v7H6V11H3l9-8z"/></svg>
        Beranda
      </a>
      <a href="{{ route('penitipan2') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl bg-purple-200 font-semibold text-purple-700">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7L8 5z"/></svg>
        Mulai Penitipan
      </a>
      <a href="{{ route('kucingsaya') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-purple-100">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/></svg>
        Kucing Saya
      </a>
    </nav>
    <div class="text-xs text-gray-400 mt-10">© PawPal</div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-10">
    <!-- Topbar -->
    <header class="flex justify-end items-center mb-10">
      <a href="{{ route('akun') }}" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full border border-gray-300 grid place-items-center">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 20c0-4 4-6 8-6s8 2 8 6v2H4v-2z"/>
          </svg>
        </div>
        <span class="font-medium">Akun Saya</span>
      </a>
    </header>

    <!-- Form -->
    <h1 class="text-3xl font-bold text-center mb-2">Mulai Penitipan Kucing</h1>
    <p class="text-center text-gray-600 mb-10">Isi formulir berikut untuk memulai penitipan kucing kesayangan Anda</p>

    <form action="{{ route('penitipan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
      @csrf
      <div class="grid grid-cols-2 gap-8">

        <!-- Informasi Pemilik -->
        <div class="bg-[#ede4ff] p-8 rounded-2xl shadow">
          <h3 class="text-xl font-semibold mb-6 flex items-center gap-2">👤 Informasi Pemilik</h3>
          <label class="block mb-2">Nama Lengkap</label>
          <input type="text" name="nama_pemilik" placeholder="Masukkan nama lengkap" class="w-full p-3 rounded-lg border">

          <label class="block mt-4 mb-2">Nomor Telepon</label>
          <input type="text" name="telepon_pemilik" placeholder="+62" class="w-full p-3 rounded-lg border">

          <label class="block mt-4 mb-2">Email</label>
          <input type="email" name="email_pemilik" placeholder="Masukkan email" class="w-full p-3 rounded-lg border">

          <label class="block mt-4 mb-2">Alamat Lengkap</label>
          <input type="text" name="alamat_pemilik" placeholder="Jl. Contoh No. 123, Jakarta" class="w-full p-3 rounded-lg border">
        </div>

        <!-- Informasi Kucing -->
        <div class="bg-[#ede4ff] p-8 rounded-2xl shadow">
          <h3 class="text-xl font-semibold mb-6 flex items-center gap-2">🐾 Informasi Kucing</h3>
          <label class="block mb-2">Ras Kucing*</label>
          <input type="text" name="ras_kucing" placeholder="Himalaya" class="w-full p-3 rounded-lg border">

          <label class="block mt-4 mb-2">Nama Kucing</label>
          <input type="text" name="nama_kucing" placeholder="Nama kucing" class="w-full p-3 rounded-lg border">

          <label class="block mt-4 mb-2">Usia Kucing*</label>
          <input type="text" name="usia_kucing" placeholder="2 tahun" class="w-full p-3 rounded-lg border">

          <label class="block mt-4 mb-2">Berat Badan*</label>
          <input type="text" name="berat_kucing" placeholder="4.5 kg" class="w-full p-3 rounded-lg border">

          <label class="block mt-4 mb-2">Jenis Kelamin*</label>
          <div class="flex gap-6">
            <label class="flex items-center"><input type="radio" name="gender_kucing" value="Jantan" class="mr-2"> Jantan</label>
            <label class="flex items-center"><input type="radio" name="gender_kucing" value="Betina" class="mr-2"> Betina</label>
          </div>

          <label class="block mt-4 mb-2">Foto Kucing*</label>
          <div class="upload-box border-2 border-dashed border-purple-400 p-8 rounded-lg text-center cursor-pointer hover:bg-purple-100" onclick="document.getElementById('foto_kucing').click();">
            <div class="text-4xl mb-2">📷</div>
            <div>Klik untuk upload foto kucing</div>
            <div class="text-sm text-gray-500">JPG, PNG maksimal 5 MB</div>
          </div>
          <input type="file" id="foto_kucing" name="foto_kucing" class="hidden" accept="image/*">
        </div>
      </div>

      <div class="flex justify-center">
        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-full text-lg font-semibold">SELANJUTNYA</button>
      </div>
    </form>
  </main>
</div>
</body>
</html>
