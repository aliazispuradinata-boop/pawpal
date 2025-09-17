
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PawPal –iuytdrg</title>
  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/pemilik.css') }}"/>
</head>
<body class="min-h-screen text-[var(--pp-dark)]">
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
          <li><a href="{ route('kucing.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-8-5.686-8-11a5 5 0 019-3 5 5 0 019 3c0 5.314-8 11-8 11z"/></svg>Kucing</a></li>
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
  <main class="container">
    <div class="title-row">
      <h2 class="judul-pemilik">Daftar Pemilik</h2>
      <button class="btn-tambah">+ Tambah data</button>
    </div>
    <p class="subtitle">kelola informasi pemilik hewan</p>

    <!-- Statistik -->
    <div class="stats">
      <div class="stat-box">
        <h3>{{ $pemilik->count() }}</h3>
        <p>Total Pemilik</p>
      </div>
      <div class="stat-box active">
        <h3>{{ $pemilik->where('kunjungan', '>', 1)->count() }}</h3>
        <p>Pemilik Aktif</p>
      </div>
      <div class="stat-box new">
        <h3>{{ $pemilik->where('kunjungan', '=', 1)->count() }}</h3>
        <p>Pemilik Baru</p>
      </div>
    </div>

    <!-- Search -->
    <div class="search-box">
      <input type="text" placeholder="🔍Cari nama kucing atau pemilik..">
    </div>

    <!-- List & Detail -->
    <div class="content">
      <!-- List Pemilik -->
      <div class="owner-list">
        @foreach($pemilik as $owner)
          <div class="owner-card {{ $loop->first ? '' : 'owner-card2' }}">
            <img src="{{ asset('asset/default-avatar.png') }}" alt="{{ $owner->nama_pemilik }}">
            <div>
              <h4>{{ $owner->nama_pemilik }}</h4>
              <p>{{ $owner->kunjungan }} Kunjungan</p>
              <span class="status {{ $owner->kunjungan > 1 ? 'aktif' : 'baru' }}">
                {{ $owner->kunjungan > 1 ? 'Aktif' : 'Baru' }}
              </span>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Detail Pemilik -->
      @if($pemilik->count() > 0)
        @php
          $firstOwner = $pemilik->first();
          $cats = \App\Models\Penitipan::where('email_pemilik', $firstOwner->email_pemilik)->get();
        @endphp
        <div class="card-big">
          <img src="{{ asset('asset/default-avatar.png') }}" alt="{{ $firstOwner->nama_pemilik }}">
          <div class="card-info">
            <div class="card-header">
              <h2>
                {{ $firstOwner->nama_pemilik }}
                <span class="badge pojok-kanan {{ $firstOwner->kunjungan > 1 ? 'aktif' : 'baru' }}">
                  {{ $firstOwner->kunjungan > 1 ? 'Aktif' : 'Baru' }}
                </span>
              </h2>
            </div>
            @if($cats->count() > 0)
              <p><b>Kucing yang dititipkan:</b></p>
              @foreach($cats as $cat)
                <p>• {{ $cat->nama_kucing }} ({{ $cat->ras_kucing }})</p>
              @endforeach
            @endif
            <p>📧 {{ $firstOwner->email_pemilik }}</p>
            <p>📞 {{ $firstOwner->telepon_pemilik }}</p>
            <p class="kunjungan">Kunjungan: {{ $firstOwner->kunjungan }}x</p>
            <p class="jalan">📍 {{ $firstOwner->alamat_pemilik ?? 'Alamat tidak tersedia' }}</p>
              </button>
            </form>
          </div>
        </div>
      @else
        <div class="card-big">
          <div class="card-info">
            <p>Tidak ada data pemilik yang tersedia.</p>
          </div>
        </div>
      @endif
    </div>
  </div>
  </main>
</body>
</html>



