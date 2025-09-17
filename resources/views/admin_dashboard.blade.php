<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="{{ asset('css/dashboardadmin.css') }}">
  <style>
    .action-btn { padding: 6px 16px; border-radius: 8px; border: none; font-weight: bold; cursor: pointer; margin-right: 6px; }
    .edit-btn { background: #ffd966; color: #3d1e6e; }
    .delete-btn { background: #f44336; color: #fff; }
    .add-btn { position: absolute; top: 32px; right: 48px; background: #6c3bbf; color: #fff; padding: 12px 24px; border-radius: 12px; font-weight: bold; border: none; cursor: pointer; font-size: 1.1em; z-index: 10; }
    .modal-bg { position: fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.25); display:none; align-items:center; justify-content:center; z-index:999; }
    .modal { background:#fff; border-radius:18px; padding:32px 28px; min-width:340px; box-shadow:0 4px 24px #d1c4e9; }
    .modal h3 { color:#6c3bbf; margin-bottom:18px; }
    .modal label { display:block; margin-top:12px; color:#3d1e6e; }
    .modal input, .modal select { width:100%; padding:8px 12px; border-radius:8px; border:1px solid #e3d1f7; margin-top:4px; }
    .modal .modal-actions { margin-top:24px; text-align:right; }
    .modal .modal-actions button { margin-left:8px; }
  </style>
</head>
<body>
  <div class="admin-container">
    <aside class="sidebar">
      <div class="logo"><img src="{{ asset('asset/logo.jpg') }}" alt="Logo"></div>
      <nav>
        <a href="{{ route('admin.dashboard') }}" class="menu active"> Dashboard</a>
          
        <a href="{{ route('admin.pemilik') }}" class="menu"> Pemilik</a>
        <a href="{{ route('admin.pembayaran') }}" class="menu">Manajemen Pembayaran</a>
        <!-- Removed Jadwal link as per user request -->
      </nav>
      <div class="logout-section">
        <form action="{{ route('admin.logout') }}" method="POST" style="margin-top: auto;">
          @csrf
          <button type="submit" class="logout-btn">Logout</button>
        </form>
      </div>
    </aside>
    <main class="main">
      <button class="add-btn" onclick="showAddModal()">+ Tambah Penitipan</button>
      <header>
        <h1>Dashboard Admin</h1>
        <p>Selamat Datang, {{ session('admin_username') }}</p>
      </header>
      @if(session('success'))
        <div class="alert alert-success" role="alert">
          {{ session('success') }}
        </div>
      @endif
      <section>
        <h2>Data Penitipan Kucing</h2>
        <table class="dashboard-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Kucing</th>
              <th>Ras</th>
              <th>Pemilik</th>
              <th>Email Pemilik</th>
              <th>Telepon</th>
              <th>Check-in</th>
              <th>Check-out</th>
              <th>Durasi</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($penitipan as $i => $data)
            <tr>
              <td>{{ $i+1 }}</td>
              <td>{{ $data->nama_kucing }}</td>
              <td>{{ $data->ras_kucing }}</td>
              <td>{{ $data->nama_pemilik }}</td>
              <td>{{ $data->email_pemilik }}</td>
              <td>{{ $data->telepon_pemilik }}</td>
              <td>
                @if($data->jadwalPenitipan)
                  {{ $data->jadwalPenitipan->tanggal_penitipan ? $data->jadwalPenitipan->tanggal_penitipan->format('d/m/Y') : '-' }}
                  {{ $data->jadwalPenitipan->waktu_check_in ?? '' }}
                @else
                  -
                @endif
              </td>
              <td>
                @if($data->jadwalPenitipan)
                  {{ $data->jadwalPenitipan->tanggal_pengambilan ? $data->jadwalPenitipan->tanggal_pengambilan->format('d/m/Y') : '-' }}
                  {{ $data->jadwalPenitipan->waktu_check_out ?? '' }}
                @else
                  -
                @endif
              </td>
              <td>
                @if($data->jadwalPenitipan)
                  {{ $data->jadwalPenitipan->durasi_penginapan }} hari
                @else
                  -
                @endif
              </td>
              <td>{{ ucfirst($data->status ?? 'proses') }}</td>
              <td>
                <form action="{{ route('admin_kucing.destroy', $data->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="action-btn delete-btn" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </section>
      <!-- Modal Tambah/Edit -->
      <div class="modal-bg" id="modal-bg">
        <div class="modal" id="modal-content">
          <!-- Form akan diisi via JS -->
        </div>
      </div>
    </main>
  </div>
  <script>
    function showAddModal() {
      document.getElementById('modal-bg').style.display = 'flex';
      document.getElementById('modal-content').innerHTML = `
        <h3>Tambah Data Penitipan</h3>
<form action='{{ route('penitipan.store') }}' method='POST'>
          @csrf
          <label>Nama Kucing</label><input name='nama_kucing' required>
          <label>Ras Kucing</label><input name='ras_kucing' required>
          <label>Nama Pemilik</label><input name='nama_pemilik' required>
          <label>Email Pemilik</label><input name='email_pemilik' type='email' required>
          <label>Telepon</label><input name='telepon_pemilik' required>
          <label>Check-in</label><input name='tanggal_penitipan' type='datetime-local' required>
          <label>Check-out</label><input name='tanggal_pengambilan' type='datetime-local' required>
          <label>Durasi</label><input name='durasi_penginapan' type='number' min='1' required>
          <label>Status</label>
          <select name='status_penitipan'>
            <option value='1'>Berlangsung</option>
            <option value='0'>Selesai</option>
          </select>
          <div class='modal-actions'>
            <button type='button' onclick='closeModal()'>Batal</button>
            <button type='submit' class='edit-btn'>Simpan</button>
          </div>
        </form>
      `;
    }
    function showEditModal(id) {
      // Untuk demo, form edit sama dengan tambah, hanya action dan value berbeda
      // Untuk produksi, gunakan AJAX untuk ambil data by id
      document.getElementById('modal-bg').style.display = 'flex';
      document.getElementById('modal-content').innerHTML = `
        <h3>Edit Data Penitipan</h3>
        <form action='/admin/penitipan/edit/${id}' method='POST'>
          @csrf
          @method('PUT')
          <label>Nama Kucing</label><input name='nama_kucing' required>
          <label>Ras Kucing</label><input name='ras_kucing' required>
          <label>Nama Pemilik</label><input name='nama_pemilik' required>
          <label>Email Pemilik</label><input name='email_pemilik' type='email' required>
          <label>Telepon</label><input name='telepon_pemilik' required>
          <label>Check-in</label><input name='tanggal_penitipan' type='datetime-local' required>
          <label>Check-out</label><input name='tanggal_pengambilan' type='datetime-local' required>
          <label>Durasi</label><input name='durasi_penginapan' type='number' min='1' required>
          <label>Status</label>
          <select name='status_penitipan'>
            <option value='1'>Berlangsung</option>
            <option value='0'>Selesai</option>
          </select>
          <div class='modal-actions'>
            <button type='button' onclick='closeModal()'>Batal</button>
            <button type='submit' class='edit-btn'>Simpan</button>
          </div>
        </form>
      `;
    }
    function closeModal() {
      document.getElementById('modal-bg').style.display = 'none';
    }
  </script>
</body>
</html>
