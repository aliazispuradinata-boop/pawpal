<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PawPal – Profil</title>
  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/akunsaya.css') }}">
  
</head>
<body class="min-h-screen bg-[var(--pp-bg)] text-[var(--pp-dark)]">
  <style>
  .body {
    background: linear-gradient(135deg, #A855F7 0%, #F472B6 100%);
    /* Tambahkan gaya lain sesuai kebutuhan */
  } 
  </style>
  <div class="flex">
    <!-- Sidebar (sama seperti beranda) -->
    <aside class="w-60 min-h-screen bg-white/80 backdrop-blur-md border-r border-black/5 p-4 flex flex-col gap-6 sticky top-0">
      <div><img src="{{ asset('asset/logo.jpg') }}" alt="Logo PawPal" class="w-10 h-10 object-contain" /></div>
      <div class="flex items-center gap-2">
        <span class="pawpal-title">PawPal</span>
      </div>
      <nav class="flex-1">
           <ul class="space-y-2 text-sm">
          <li>
             <a href="{{ route('beranda') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl bg-[var(--pp-card)] font-medium">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v10h-5V14H11v7H6V11H3l9-8z"/></svg>
              Beranda
            </a>
          </li>
          <li><a href="{{ route('penitipan2') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5z"/></svg>Mulai Penitipan</a></li>
          <li><a href="{{ route('kucingsaya') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/></svg>Kucing Saya</a></li>
          <li><a href="{{ route('akun') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl bg-[var(--pp-card)] font-medium"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-5.33 0-8 3.333-8 6v2h16v-2c0-2.667-2.67-6-8-6z"/></svg>Akun Saya</a></li>
          <li><a href="{{ route('hubungikami') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M2 6h20v12H2V6zm2 2v2h16V8H4z"/></svg>Hubungi Kami</a></li>
        </ul>
      </nav>
      <div class="text-xs text-black/60">© PawPal</div>
    </aside>

    <!-- Content -->
    <main class="flex-1 min-h-screen">
      <!-- Topbar -->
      <header class="h-16 bg-white/80 backdrop-blur-md border-b border-black/5 flex items-center justify-end px-6 sticky top-0 z-20">
        <a href="#" class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full border border-black/20 grid place-items-center overflow-hidden">
            @if($lastPenitipan && $lastPenitipan->foto_pemilik)
              <img src="{{ asset('storage/' . $lastPenitipan->foto_pemilik) }}" alt="Foto Pemilik" class="w-full h-full object-cover">
            @else
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6v2H4v-2z"/>
              </svg>
            @endif
          </div>
          <span class="font-medium">Akun Saya</span>
        </a>
      </header>

      <!-- Profil -->
      <section class="p-10 flex justify-center">
        <div class="bg-[#EAD6FF] rounded-2xl p-8 shadow-lg flex flex-col md:flex-row gap-8 items-center w-full max-w-3xl border border-[#d1b3ff] relative" style="box-shadow: 4px 6px 16px #d1b3ff40;">
          <!-- Avatar -->
          <div class="w-32 h-32 rounded-full bg-[#D1B3FF] flex items-center justify-center text-4xl font-bold border-2 border-[#b388ff] overflow-hidden">
            @if($lastPenitipan && $lastPenitipan->foto_pemilik)
              <img src="{{ asset('storage/' . $lastPenitipan->foto_pemilik) }}" alt="Foto Pemilik" class="w-full h-full object-cover">
            @elseif($user)
              {{ strtoupper(substr($user->username ?? $user->nama_lengkap,0,2)) }}
            @endif
          </div>
          <!-- Data -->
          <div class="flex-1 flex flex-col gap-2">
            <div class="flex items-center gap-3">
              <h2 class="text-3xl font-bold text-[#3B2063]">{{ $user->nama_lengkap ?? $user->username ?? '-' }}</h2>
              <span class="ml-2 text-base text-[#7C4DFF]">Bergabung {{ \Carbon\Carbon::parse($user->created_at ?? now())->translatedFormat('F Y') }}</span>
            </div>
            <div class="flex flex-wrap gap-6 mt-4">
              <!-- Email -->
              <div class="flex items-center gap-2 text-lg text-[#3B2063]">
                <svg class="w-6 h-6" fill="none" stroke="#7C4DFF" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" stroke="#7C4DFF" stroke-width="2"/><path d="M3 7l9 6 9-6" stroke="#7C4DFF" stroke-width="2"/></svg>
                <span>{{ $user->email ? substr($user->email,0,2).'****'.substr($user->email,strpos($user->email,'@')) : '-' }}</span>
              </div>
              <!-- Telepon -->
              <div class="flex items-center gap-2 text-lg text-[#3B2063]">
                <svg class="w-6 h-6" fill="none" stroke="#7C4DFF" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92V21a1 1 0 01-1.09 1A19.72 19.72 0 013 5.09 1 1 0 014 4h4.09a1 1 0 011 .75l1.13 4.52a1 1 0 01-.29 1L8.21 12.21a16 16 0 007.58 7.58l1.94-1.94a1 1 0 011-.29l4.52 1.13a1 1 0 01.75 1V20a1 1 0 01-1 1z"/></svg>
                <span>{{ $user->telepon ?? '-' }}</span>
              </div>
            </div>
            <div class="flex flex-wrap gap-6 mt-2">
              <!-- Alamat -->
              <div class="flex items-center gap-2 text-lg text-[#3B2063]">
                <svg class="w-6 h-6" fill="none" stroke="#7C4DFF" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-6-5.686-6-10A6 6 0 0112 3a6 6 0 016 6c0 4.314-6 10-6 10z"/><circle cx="12" cy="9" r="2.5" fill="#7C4DFF"/></svg>
                <span>{{ $user->alamat ?? '-' }}</span>
              </div>
              <!-- Pecinta Kucing -->
              <div class="flex items-center gap-2 text-lg text-[#3B2063]">
                <svg class="w-6 h-6" fill="none" stroke="#7C4DFF" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21C12 21 4 13.5 4 8.5C4 5.5 6.5 3 9.5 3C11.04 3 12.5 3.99 13 5.36C13.5 3.99 14.96 3 16.5 3C19.5 3 22 5.5 22 8.5C22 13.5 12 21 12 21Z" stroke="#7C4DFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Pecinta Kucing</span>
              </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-8">
              @csrf
              <button type="submit" class="px-6 py-2 rounded-full bg-[#B388FF] text-white font-semibold hover:bg-[#7C4DFF] transition">Log out</button>
            </form>
          </div>
        </div>
      </section>
    </main>
  </div>
</body>
</html>