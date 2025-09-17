<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kucing Saya</title>
  <link rel="stylesheet" href="{{ asset('css/kucingsaya.css') }}" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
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
            <a href="#" class="flex items-center gap-3 px-3 py-3 rounded-xl bg-[var(--pp-card)] font-medium">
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

  <div class="kucing-section">
    <h1>Kucing saya</h1>
    <p>Monitor kucing yang dititipkan</p>

    @if(session('success'))
      <div class="success-message">
        {{ session('success') }}
      </div>
    @endif

    <div class="summary-cards">
      <div class="summary-card">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41 0.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        <div>3</div>
        <div>Kucing Sehat</div>
      </div>
      <div class="summary-card">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 3v10h5l-6 7v-10H7l6-7z"/></svg>
        <div>2</div>
        <div>Kucing Aktif</div>
      </div>
      <div class="summary-card">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 15h-2v-2h2zm0-4h-2V7h2z"/></svg>
        <div>3</div>
        <div>Nafsu Makan Baik</div>
      </div>
      <div class="summary-card">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 4a8 8 0 1 0 8 8 8 8 0 0 0-8-8z"/></svg>
        <div>3</div>
        <div>Kamar yang terisi</div>
      </div>
    </div>

    <div class="kucing-list-container">
      <div class="kucing-list">
        <h2>Monitor kucing yang dititipkan</h2>
        @foreach($penitipan as $item)
          <div class="kucing-card">
            <img src="{{ route('foto.kucing', $item->id) }}" alt="Foto Kucing" />
            <div class="kucing-info">
              <div class="kucing-nama">
                {{ $item->nama_kucing }}
                <span class="kucing-status">{{ ucfirst($item->status) }}</span>
              </div>
              <div class="kucing-ras">{{ $item->ras_kucing }} &bull; {{ $item->usia_kucing }} tahun</div>
            </div>
          </div>
        @endforeach
      </div>

      @if($penitipan->count())
      <div class="kucing-detail">
        @php
          $first = $penitipan->first();
        @endphp
        @if($first)
          <img src="{{ route('foto.kucing', $first->id) }}" alt="Foto Kucing Detail" />
          <div class="kucing-detail-info">
            <h2>
              {{ $first->nama_kucing }}
              <span class="kucing-status">{{ ucfirst($first->status) }}</span>
            </h2>
            <p>{{ $first->ras_kucing }} {{ $first->usia_kucing }} tahun</p>
            <p>Pemilik: {{ $first->nama_pemilik ?? 'N/A' }}</p>

            <div class="health-stats">
              <div class="health-stat">Sehat</div>
              <div class="health-stat">ceria</div>
              <div class="health-stat">Baik</div>
              <div class="health-stat temperature">38.5</div>
            </div>
          </div>
        @endif
      </div>
      @endif
    </div>
  </div>
</body>
</html>
