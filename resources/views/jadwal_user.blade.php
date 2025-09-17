<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Jadwal Penitipan</title>
  <link rel="stylesheet" href="{{ asset('css/jadwal_user.css') }}" />
</head>
<body>
  <div class="container">
    <aside class="sidebar">
      <div class="logo">
        <img src="{{ asset('asset/logo.jpg') }}" alt="Logo" />
        <h2>PawPal</h2>
      </div>
      <nav>
        <ul>
          <li><a href="{{ route('beranda') }}" class="menu"><i>🏠</i> Beranda</a></li>
          <li><a href="{{ route('penitipan2') }}" class="menu"><i>➕</i> Mulai Penitipan</a></li>
          <li><a href="{{ route('kucingsaya') }}" class="menu"><i>👁</i> Kucing Saya</a></li>
          <li><a href="{{ route('jadwal.index') }}" class="menu active"><i>📅</i> Jadwal</a></li>
          <li><a href="{{ route('akun') }}" class="menu"><i>👤</i> Akun Saya</a></li>
          <li><a href="{{ route('hubungikami') }}" class="menu"><i>📞</i> Hubungi Kami</a></li>
        </ul>
      </nav>
    </aside>
    <main class="main">
      <section class="kucing-section">
        <h1>Jadwal Penitipan</h1>
        <p>Monitor kucing yang dititipkan</p>

        <div class="summary-cards">
          <div class="summary-card">
            <div class="icon">❤️</div>
            <div class="count">{{ $jadwals->count() }}</div>
            <div class="label">Kucing Aktif</div>
          </div>
          <div class="summary-card">
            <div class="icon">📅</div>
            <div class="count">{{ $jadwals->where('tanggal_checkin', '>=', now()->format('Y-m-d'))->count() }}</div>
            <div class="label">Jadwal Mendatang</div>
          </div>
          <div class="summary-card">
            <div class="icon">✅</div>
            <div class="count">{{ $jadwals->where('tanggal_checkout', '<', now()->format('Y-m-d'))->count() }}</div>
            <div class="label">Selesai</div>
          </div>
          <div class="summary-card">
            <div class="icon">🏠</div>
            <div class="count">{{ $jadwals->count() }}</div>
            <div class="label">Kamar Terisi</div>
          </div>
        </div>

        <div class="monitor-section">
          <div class="cat-list">
            <h3>Daftar Kucing</h3>
            @if($jadwals->count())
              @foreach($jadwals as $jadwal)
                <div class="cat-card">
                  @if($jadwal->penitipan && $jadwal->penitipan->foto_kucing)
                    <img src="{{ route('foto.kucing', $jadwal->penitipan->id) }}" alt="Foto Kucing" />
                  @else
                    <img src="{{ asset('asset/kucing1.jpg') }}" alt="Foto Kucing" />
                  @endif
                  <div class="monitor-info">
                    <div class="monitor-nama">{{ $jadwal->penitipan->nama_kucing ?? 'N/A' }}</div>
                    <div class="monitor-ras">{{ $jadwal->penitipan->ras_kucing ?? 'N/A' }}</div>
                    <div class="monitor-status">
                      @if($jadwal->tanggal_checkout < now()->format('Y-m-d'))
                        Selesai
                      @elseif($jadwal->tanggal_checkin <= now()->format('Y-m-d'))
                        Sedang Penitipan
                      @else
                        Akan Datang
                      @endif
                    </div>
                  </div>
                </div>
              @endforeach
            @else
              <div class="empty-msg">
                <p>Belum ada kucing yang dijadwalkan penitipan.</p>
              </div>
            @endif
          </div>

          <div class="cat-detail">
            @if($jadwals->count())
              @php
                $first = $jadwals->first();
              @endphp
              @if($first->penitipan && $first->penitipan->foto_kucing)
                <img src="{{ route('foto.kucing', $first->penitipan->id) }}" alt="Foto Kucing" class="detail-photo" />
              @else
                <img src="{{ asset('asset/kucing1.jpg') }}" alt="Foto Kucing" class="detail-photo" />
              @endif
              <div class="detail-info">
                <h3>{{ $first->penitipan->nama_kucing ?? 'N/A' }}</h3>
                <p>{{ $first->penitipan->ras_kucing ?? 'N/A' }} - {{ $first->penitipan->usia_kucing ?? '' }} tahun</p>
                <p>Pemilik: {{ $first->penitipan->nama_pemilik ?? 'N/A' }}</p>
                <div class="badges">
                  <span class="badge sehat">Kesehatan: Sehat</span>
                  <span class="badge ceria">Mood: Ceria</span>
                  <span class="badge baik">Nafsu Makan: Baik</span>
                  <span class="badge suhu">Suhu: 38.5°C</span>
                </div>
              </div>
            @else
              <div class="empty-detail">
                <i>🐱</i>
                <h3>Tidak ada data kucing</h3>
                <p>Silakan lakukan penitipan terlebih dahulu</p>
                <a href="{{ route('penitipan2') }}" class="btn">Mulai Penitipan</a>
              </div>
            @endif
          </div>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
