<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Kucing</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons CDN (optional, jika pakai <i class="bi bi-search"></i>) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="{{ asset('css/adminkucing.css') }}">
</head>
<body>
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
        <form action="{{ route('admin.logout') }}" method="POST" class="ml-4">
          @csrf
          <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Logout</button>
        </form>
      </header>
  <main class="main">
    <div class="navbar mb-4">
      <h2 class="navbar-title">Daftar Kucing</h2>
      <p class="navbar-subtitle">Kelola semua kucing yang dititipkan</p>
    </div>
    @if(session('success'))
      <div class="alert alert-success" role="alert">
        {{ session('success') }}
      </div>
    @endif
    <div class="row g-3 mb-4">
      <div class="col-3">
        <div class="card bg-purple text-center p-3">
          <h4>{{ $kucing->count() }}</h4>
          <p class="mb-0">Total Kucing</p>
        </div>
      </div>
      <div class="col-3">
        <div class="card bg-purple text-center p-3">
          <h4>
            {{ method_exists($kucing, 'where') ? $kucing->where('status','dititip')->count() : '-' }}
          </h4>
          <p class="mb-0">Sedang Dititip</p>
        </div>
      </div>
      <div class="col-3">
        <div class="card bg-purple text-center p-3">
          <h4>
            {{ method_exists($kucing, 'where') ? $kucing->where('status','terjadwal')->count() : '-' }}
          </h4>
          <p class="mb-0">Terjadwal</p>
        </div>
      </div>
      <div class="col-3">
        <div class="card bg-purple text-center p-3">
          <h4>
            {{ method_exists($kucing, 'where') ? $kucing->where('status','pulang')->count() : '-' }}
          </h4>
          <p class="mb-0">Sudah Pulang</p>
        </div>
      </div>
    </div>
    <div class="input-group mb-4">
      <input type="text" class="form-control" placeholder="Cari nama kucing atau pemilik...">
      <button class="btn btn-outline-secondary" type="button"><i class="bi bi-search"></i></button>
    </div>
    <div class="row g-3 justify-content-center">
      @foreach($kucing as $data)
        <div class="col-md-6 d-flex justify-content-center">
          <div class="card bg-light-purple p-3">
            <div class="d-flex align-items-center">
              @if($data->foto_kucing)
                <img src="{{ route('foto.kucing', $data->id) }}" alt="Foto Kucing" class="cat-img-placeholder me-2" style="object-fit:cover;">
              @else
                <span class="cat-img-placeholder me-2">No Image</span>
              @endif
              <div class="cat-info" id="view-{{ $data->id }}">
                <h5>{{ $data->nama_kucing }}</h5>
                <p>
                  Jenis: {{ $data->ras_kucing }}<br>
                  Umur: {{ $data->usia_kucing }}<br>
                  Pemilik: {{ $data->nama_pemilik }}<br>
                  @if($data->jadwalPenitipan)
                    Masuk: {{ $data->jadwalPenitipan->tanggal_checkin }}<br>
                    Keluar: {{ $data->jadwalPenitipan->tanggal_checkout }}<br>
                    Durasi: {{ $data->jadwalPenitipan->durasi_hari }} hari
                  @else
                    Masuk: -<br>
                    Keluar: -<br>
                    Durasi: - hari
                  @endif
                  Status: {{ $data->status }}<br>
                  @if($data->pembayaran)
                    Pembayaran: {{ $data->pembayaran->is_paid ? 'Lunas' : 'Belum Bayar' }}
                  @else
                    Pembayaran: Belum diatur
                  @endif
                </p>
              </div>
              <form id="form-{{ $data->id }}" class="cat-edit-form d-none" action="{{ route('kucing.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="text" name="nama_kucing" value="{{ $data->nama_kucing }}" class="form-control mb-1" required>
                <input type="text" name="ras_kucing" value="{{ $data->ras_kucing }}" class="form-control mb-1" required>
                <input type="text" name="usia_kucing" value="{{ $data->usia_kucing }}" class="form-control mb-1" required>
                <input type="file" name="foto_kucing" class="form-control mb-1">
                <input type="text" name="nama_pemilik" value="{{ $data->nama_pemilik }}" class="form-control mb-1" required>
                <input type="date" name="tanggal_penitipan" value="{{ $data->tanggal_penitipan }}" class="form-control mb-1" required>
                <input type="date" name="tanggal_pengambilan" value="{{ $data->tanggal_pengambilan }}" class="form-control mb-1" required>
                <input type="number" name="durasi_penginapan" value="{{ $data->durasi_penginapan }}" class="form-control mb-1" required>
                <div class="mb-1">
                  <select name="status" class="form-control" required>
                    <option value="dititip" {{ $data->status == 'dititip' ? 'selected' : '' }}>Dititip</option>
                    <option value="terjadwal" {{ $data->status == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                    <option value="pulang" {{ $data->status == 'pulang' ? 'selected' : '' }}>Sudah Pulang</option>
                  </select>
                </div>
                <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="toggleEdit({{ $data->id }}, false)">Batal</button>
              </form>
            </div>
            <div class="mt-2">
              <button class="btn btn-sm btn-warning" onclick="toggleEdit({{ $data->id }}, true)">Edit</button>
              <form action="{{ route('admin_kucing.destroy', $data->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <script>
    function toggleEdit(id, show) {
      document.getElementById('view-' + id).classList.toggle('d-none', show);
      document.getElementById('form-' + id).classList.toggle('d-none', !show);
    }
    </script>
  </main>
</div>
</body>
</html>
