
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Virtual Account Pembayaran - PawPal</title>
  <link rel="stylesheet" href="{{ asset('css/virtual-account.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <!-- Header -->
    <header class="header">
      <div class="logo">
        <img src="{{ asset('asset/logo.jpg') }}" alt="PawPal Logo">
        <span>PawPal</span>
      </div>
      <nav class="nav">
        <a href="{{ route('beranda') }}">Beranda</a>
        <a href="{{ route('penitipan2') }}">Penitipan</a>
        <a href="{{ route('kucingsaya') }}">Kucing Saya</a>
      </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
      <div class="payment-card">
        <div class="card-header">
          <div class="icon">
            <i class="fas fa-credit-card"></i>
          </div>
          <h1>Virtual Account Pembayaran</h1>
          <p class="subtitle">Detail pembayaran penitipan kucing Anda</p>
        </div>

        <div class="card-body">
          @if(session('success'))
          <div class="alert alert-success" style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
          </div>
          @endif
          @if(isset($virtual_account) && $virtual_account)
          <div class="va-details">
            <!-- Transaction Details -->
            @if(isset($penitipan) && isset($pembayaran))
            <div class="transaction-summary" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
              <h4 style="margin-bottom: 10px; color: #333;">Detail Transaksi</h4>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 14px;">
                <div><strong>Nama Kucing:</strong> {{ $penitipan->nama_kucing }}</div>
                <div><strong>Ras Kucing:</strong> {{ $penitipan->ras_kucing }}</div>
                <div><strong>Durasi Penitipan:</strong> {{ $penitipan->jadwalPenitipan->durasi_penginapan }} hari</div>
                <div><strong>Status Pembayaran:</strong>
                  <span style="color: {{ $pembayaran->is_paid ? '#10b981' : '#f59e0b' }};">
                    {{ $pembayaran->is_paid ? 'Sudah Dibayar' : 'Belum Dibayar' }}
                  </span>
                </div>
              </div>
            </div>
            @endif

            <div class="bank-info">
              <div class="bank-logo">
                <span class="bank-name">{{ $virtual_account['bank'] }}</span>
              </div>
              <div class="va-number">
                <label>Nomor Virtual Account</label>
                <div class="va-number-display">
                  <span class="number">{{ $virtual_account['number'] }}</span>
                  <button class="copy-btn" onclick="copyToClipboard('{{ $virtual_account['number'] }}')">
                    <i class="fas fa-copy"></i>
                  </button>
                </div>
              </div>
            </div>

            <div class="payment-info">
              <div class="info-row">
                <span class="label">Bank:</span>
                <span class="value">{{ $virtual_account['bank'] }}</span>
              </div>
              <div class="info-row">
                <span class="label">Total Pembayaran:</span>
                <span class="value price">Rp {{ number_format($total_biaya, 0, ',', '.') }}</span>
              </div>
              <div class="info-row">
                <span class="label">Batas Waktu:</span>
                <span class="value deadline">{{ $virtual_account['expiry']->format('d M Y H:i') }} WIB</span>
              </div>
            </div>

            <div class="instructions">
              <h3><i class="fas fa-info-circle"></i> Instruksi Pembayaran</h3>
              <ol>
                <li>Buka aplikasi mobile banking atau kunjungi ATM</li>
                <li>Pilih menu "Transfer" atau "Pembayaran"</li>
                <li>Masukkan nomor virtual account di atas</li>
                <li>Pastikan nominal pembayaran sesuai</li>
                <li>Konfirmasi dan selesaikan pembayaran</li>
              </ol>
            </div>

            <div class="warning">
              <i class="fas fa-exclamation-triangle"></i>
              <div>
                <strong>Penting:</strong>
                <ul>
                  <li>Virtual account ini hanya berlaku untuk 1 kali pembayaran</li>
                  <li>Pembayaran harus dilakukan sebelum batas waktu yang ditentukan</li>
                  <li>Simpan bukti pembayaran untuk referensi</li>
                </ul>
              </div>
            </div>
          </div>
          @else
          <div class="no-va">
            <i class="fas fa-times-circle"></i>
            <h3>Data Virtual Account Tidak Ditemukan</h3>
            <p>Silakan kembali ke halaman penitipan untuk membuat virtual account baru.</p>
            <a href="{{ route('penitipan2') }}" class="btn-primary">Kembali ke Penitipan</a>
          </div>
          @endif
        </div>

        <div class="card-footer">
          <div class="actions">
            <button onclick="window.print()" class="btn-secondary">
              <i class="fas fa-print"></i> Print
            </button>
            <form method="POST" action="{{ route('virtual.account.confirm') }}" style="display: inline;">
              @csrf
              <input type="hidden" name="virtual_account_number" value="{{ $virtual_account['number'] ?? '' }}">
              <button type="submit" class="btn-primary">
                <i class="fas fa-check"></i> Konfirmasi Pembayaran
              </button>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    function copyToClipboard(text) {
      navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const btn = event.target.closest('.copy-btn');
        const originalIcon = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i>';
        btn.style.background = '#10b981';

        setTimeout(() => {
          btn.innerHTML = originalIcon;
          btn.style.background = '';
        }, 2000);
      }).catch(function(err) {
        console.error('Failed to copy: ', err);
        alert('Gagal menyalin nomor virtual account');
      });
    }

    // Auto refresh warning for expiry
    @if(session('virtual_account'))
    setInterval(function() {
      const expiryTime = new Date('{{ session('virtual_account')['expiry']->format('Y-m-d H:i:s') }}');
      const now = new Date();
      const timeLeft = expiryTime - now;

      if (timeLeft <= 0) {
        location.reload();
      } else if (timeLeft <= 3600000) { // Less than 1 hour
        document.querySelector('.deadline').style.color = '#ef4444';
        document.querySelector('.deadline').innerHTML += ' <i class="fas fa-clock" style="color: #ef4444;"></i>';
      }
    }, 60000); // Check every minute
    @endif
  </script>
</body>
</html>
