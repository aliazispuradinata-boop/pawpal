

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PawPal – Beranda</title>
  <!-- Tailwind via CDN --><script src="https://cdn.tailwindcss.com"></script>
  
  <link rel="stylesheet" href="{{ asset('css/beranda.css') }}" />
</head>
<body class="min-h-screen bg-[var(--pp-bg)] text-[var(--pp-dark)]">
@if(session('success'))
  <script>
    alert("{{ session('success') }}");
  </script>
@endif
  <!-- Splashscreen (mirip login) -->
  <div id="splashscreen" style="position:fixed;z-index:9999;inset:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#A855F7 0%,#C084FC 100%);">
    <div style="text-align:center;">
      <div style="background:white;border-radius:50%;width:90px;height:90px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 16px #a855f7;margin:auto;">
        <img src="{{ asset('asset/logo.jpg') }}" alt="Logo PawPal" style="width:70px;height:70px;border-radius:50%;">
      </div>
      <div style="margin-top:18px;font-size:2.2rem;font-weight:bold;color:white;letter-spacing:2px;text-shadow:0 2px 8px #a855f7;">PawPal</div>
      <div class="loader" style="margin-top:18px;">
        <span style="display:inline-block;width:14px;height:14px;border-radius:50%;background:#a855f7;animation:bounce 1s infinite alternate;"></span>
        <span style="display:inline-block;width:14px;height:14px;border-radius:50%;background:#C084FC;animation:bounce 1s infinite alternate 0.3s;margin-left:6px;"></span>
        <span style="display:inline-block;width:14px;height:14px;border-radius:50%;background:#D946EF;animation:bounce 1s infinite alternate 0.6s;margin-left:6px;"></span>
      </div>
    </div>
  </div>
  <script>
    setTimeout(function(){
      document.getElementById('splashscreen').style.display = 'none';
    }, 1800);
  </script>
  <style>
  @keyframes bounce {
    to { transform: translateY(-18px); opacity:0.5; }
  }
  </style>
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
            <a href="{{ route('akun') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl bg-[var(--pp-card)] font-medium">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v10h-5V14H11v7H6V11H3l9-8z"/></svg>
              Beranda
            </a>
          </li>
          <li><a href="{{ route('penitipan2') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5z"/></svg>Mulai Penitipan</a></li>
          <li><a href="{{ route('kucingsaya') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/></svg>Kucing Saya</a></li>
        </ul>
      </nav>
      <div class="text-xs text-black/60">© PawPal</div>
    </aside>

   <!-- Content -->
    <main class="flex-1 min-h-screen">
        <!-- Topbar -->
        <header class="h-16 bg-white/80 backdrop-blur-md border-b border-black/5 flex items-center justify-end px-6 sticky top-0 z-20">
            @if(session('username'))
            <a href="{{ route('akun') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full border border-black/20 grid place-items-center">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 4-6 8-6s8 2 8 6v2h-16v-2z"/>
                    </svg>
                </div>
                <span class="font-medium">{{ session('username') }}</span>
            </a>
            @else
            <a href="{{ route('login') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full border border-black/20 grid place-items-center">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 4-6 8-6s8 2 8 6v2h-16v-2z"/>
                    </svg>
                </div>
                <span class="font-medium">Akun Saya</span>
            </a>
            @endif
        </header>

      <section class="p-8 space-y-12">
        <!-- HERO -->
        <div class="hero-section rounded-3xl p-8 shadow-soft relative overflow-hidden">
          <div class="grid md:grid-cols-2 gap-6 items-center">
            <div class="space-y-4">
              <h1>PawLovers</h1>
              <p>DiPawpal kami percaya bahwa setiap kucing berhak mendapat perawatan terbaik. tidak peduli ras, usia, atau kondisi kucing anda
                - kami siap merawat dengan penuh
              </p>
              <div class="flex gap-3 flex-wrap">
                <a href="{{ route('penitipan2') }}" class="hero-btn px-5 py-3">Mulai Penitipan →</a>
                <a href="{{ route('hubungikami') }}" class="hero-btn-outline px-5 py-3">Hubungi Kami</a>
              </div>
            </div>
            <div class="relative">
              <img src="{{ asset('asset/kucing-removebg-preview.png') }}" alt="Hero cats">
            </div>
          </div>
        </div>

        <!-- Semua Kucing Bisa Dititipkan -->
        <section class="rounded-3xl p-8 bg-[var(--pp-card)] shadow-soft">
          <h2 class="text-2xl md:text-3xl font-extrabold text-center">Semua Kucing Bisa Dititipkan!</h2>
          <p class="text-center mt-3 opacity-80">Kami percaya setiap kucing berhak mendapat perawatan terbaik.</p>
          <div class="grid md:grid-cols-3 gap-4 mt-8">
            <div class="bg-white rounded-2xl p-5 shadow-smooth"><h3 class="font-semibold text-lg">Semua usia</h3><p class="text-sm opacity-80">Dari kitten hingga kucing senior</p></div>
            <div class="bg-white rounded-2xl p-5 shadow-smooth"><h3 class="font-semibold text-lg">Semua warna</h3><p class="text-sm opacity-80">Orange, hitam, putih, belang</p></div>
            <div class="bg-white rounded-2xl p-5 shadow-smooth"><h3 class="font-semibold text-lg">Semua kondisi</h3><p class="text-sm opacity-80">Sehat maupun dengan kebutuhan khusus</p></div>
          </div>
        </section>

        <!-- Kategori Kucing -->
        <section class="rounded-3xl p-8 bg-white shadow-soft">
          <h2 class="text-2xl md:text-3xl font-extrabold text-center">Kategori Kucing Yang Kami Rawat</h2>
          <p class="text-center mt-3 opacity-80">Kami merawat berbagai kategori kucing dengan pendekatan personal</p>
          <div class="grid md:grid-cols-3 lg:grid-cols-5 gap-6 mt-10">
            <!-- contoh card -->
            <div class="bg-[var(--pp-card)] rounded-2xl overflow-hidden shadow-smooth">
              <img src="{{ asset('asset/persia.webp') }}" class="w-full h-48 object-cover">
              <div class="p-4"><h3 class="font-semibold">Persian</h3><p class="text-sm opacity-80">Kucing berbulu panjang yang tenang dan penyayang.</p></div>
            </div>
            <div class="bg-[var(--pp-card)] rounded-2xl overflow-hidden shadow-smooth">
              <img src="{{ asset('asset/kucing1.jpg') }}" class="w-full h-48 object-cover">
              <div class="p-4"><h3 class="font-semibold">Ragdoll</h3><p class="text-sm opacity-80">Ras kucing jinak dengan bulu lembut.</p></div>
            </div>
            <div class="bg-[var(--pp-card)] rounded-2xl overflow-hidden shadow-smooth">
              <img src="{{ asset('asset/anggora.jpg') }}" class="w-full h-48 object-cover">
              <div class="p-4"><h3 class="font-semibold">Anggora</h3><p class="text-sm opacity-80">Berasal dari Turki, bulu panjang, tubuh elegan.</p></div>
            </div>
            <div class="bg-[var(--pp-card)] rounded-2xl overflow-hidden shadow-smooth">
              <img src="{{ asset('asset/maine.jpg') }}" class="w-full h-48 object-cover">
              <div class="p-4"><h3 class="font-semibold">Maine Coon</h3><p class="text-sm opacity-80">Kucing besar yang ramah, lembut, cerdas.</p></div>
            </div>
            <div class="bg-[var(--pp-card)] rounded-2xl overflow-hidden shadow-smooth">
              <img src="{{ asset('asset/calico.webp') }}" class="w-full h-48 object-cover">
              <div class="p-4"><h3 class="font-semibold">Calico</h3><p class="text-sm opacity-80">Kucing dengan pola bulu tiga warna.</p></div>
            </div>
          </div>
        </section>

        <!-- Layanan Unggulan -->
        <section class="rounded-3xl p-8 bg-gradient-to-r from-[#C084FC] via-[#A855F7] to-[#D946EF] text-white shadow-soft">
          <h2 class="text-2xl md:text-3xl font-extrabold text-center">Layanan Unggulan Kami</h2>
          <p class="text-center mt-3 opacity-90">Komitmen kami adalah memberikan perawatan terbaik</p>
          <div class="grid md:grid-cols-3 gap-8 mt-10 text-center">
            <div><div class="w-16 h-16 mx-auto grid place-items-center rounded-full bg-white/20"><svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><h3 class="font-semibold mt-4">Perawatan 24/7</h3></div>
            <div><div class="w-16 h-16 mx-auto grid place-items-center rounded-full bg-white/20"><svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-8-5.686-8-11a5 5 0 019-3 5 5 0 019 3c0 5.314-8 11-8 11z"/></svg></div><h3 class="font-semibold mt-4">Kasih Sayang Penuh</h3></div>
            <div><div class="w-16 h-16 mx-auto grid place-items-center rounded-full bg-white/20"><svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8a4 4 0 100-8 4 4 0 000 8zM2 22l4-2 6 2 6-2 4 2V9a10 10 0 10-20 0v13z"/></svg></div><h3 class="font-semibold mt-4">Fasilitas Premium</h3></div>
          </div>
        </section>

        <!-- Testimoni -->
        <section class="rounded-3xl p-8 bg-gradient-to-r from-[#8B5CF6] via-[#A855F7] to-[#EC4899] text-white shadow-soft">
          <h2 class="text-2xl md:text-3xl font-extrabold text-center">Kata Mereka Tentang Kami</h2>
          <p class="text-center mt-3 opacity-90">Kepercayaan pelanggan adalah motivasi terbesar kami</p>
          <div class="grid md:grid-cols-2 gap-6 mt-10">
            <div class="bg-white/10 rounded-2xl p-6"><div class="text-yellow-300">★★★★★</div><p class="italic mt-2">“PawPal menerima kucing kampung saya tanpa diskriminasi! Si Oren dirawat dengan baik.”</p><div class="mt-4 flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-white/20 grid place-items-center font-bold">AY</div><div><div class="font-semibold">Ahmad Yazid</div><div class="text-xs opacity-80">Pemilik Persia</div></div></div></div>
            <div class="bg-white/10 rounded-2xl p-6"><div class="text-yellow-300">★★★★★</div><p class="italic mt-2">“PawPal sangat baik dalam merawat kucing Himalaya saya! Timnya profesional.”</p><div class="mt-4 flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-white/20 grid place-items-center font-bold">YR</div><div><div class="font-semibold">Yiran</div><div class="text-xs opacity-80">Pemilik Himalaya</div></div></div></div>
          </div>
        </section>

        <!-- Footer -->
        <footer class="text-center text-sm text-black/60 py-6">© 2025 PawPal – Semua Hak Dilindungi</footer>
      </section>
    </main>
  </div>
</body>
</html>
