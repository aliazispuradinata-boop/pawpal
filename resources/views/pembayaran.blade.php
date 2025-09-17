<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pilih Metode Pembayaran</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/metodepembayaran.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl bg-[var(--pp-card)] font-medium">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v10h-5V14H11v7H6V11H3l9-8z"/></svg>
              Beranda
            </a>
          </li>
          <li>
            <a href="{{ route('penitipan2') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5z"/></svg>Mulai Penitipan
            </a>
          </li>
          <li>
            <a href="{{ route('kucingsaya') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/></svg>Kucing Saya
            </a>
          </li>
          <li>
            <a href="#" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5">
            </a>
          </li>
          <li>
            <a href="#" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-black/5">
            </a>
          </li>
        </ul>
      </nav>
      <div class="text-xs text-black/60">© PawPal</div>
    </aside>

    <main class="flex-1 min-h-screen">
      <!-- Topbar -->
      <header class="h-16 bg-white/80 backdrop-blur-md border-b border-black/5 flex items-center justify-end px-6 sticky top-0 z-20">
        @if(session('username'))
        <a href="{{ route('akun') }}" class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full border border-black/20 grid place-items-center">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6v2h-16v-2z"/></svg>
          </div>
          <span class="font-medium">{{ session('username') }}</span>
        </a>
        @else
        <a href="{{ route('login') }}" class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full border border-black/20 grid place-items-center">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6v2h-16v-2z"/></svg>
          </div>
          <span class="font-medium">Akun Saya</span>
        </a>
        @endif
      </header>

      <!-- Pembayaran Section -->
      <section class="payment-section">
        @if(session('success'))
          <div style="background:#d1f7d1;color:#2e7d32;padding:12px 18px;border-radius:8px;margin-bottom:18px;font-weight:bold;">
            {{ session('success') }}
          </div>
        @endif
        @if($errors->any())
          <div style="color:red;">
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="payment-card">
          <h2 class="payment-title">Pilih Metode Pembayaran</h2>

          <!-- Transaction Details -->
          <div class="transaction-details" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
            <h3 style="margin-bottom: 15px; color: #333;">Detail Transaksi</h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
              <span>Nama Kucing:</span>
              <strong>{{ $penitipan->nama_kucing }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
              <span>Ras Kucing:</span>
              <strong>{{ $penitipan->ras_kucing }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
              <span>Durasi Penitipan:</span>
              <strong>{{ $penitipan->jadwalPenitipan->durasi_penginapan }} hari</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; border-top: 1px solid #ddd; padding-top: 10px;">
              <span><strong>Total Pembayaran:</strong></span>
              <strong style="color: #6c3bbf; font-size: 18px;">Rp {{ number_format($total_biaya, 0, ',', '.') }}</strong>
            </div>
          </div>

          <form method="POST" action="{{ route('pembayaran.store', $penitipan->id) }}" id="payment-form">
            @csrf
            <div class="payment-group">
              <div class="payment-row">
                <span class="payment-icon"><i class="fas fa-university"></i></span>
                <span class="payment-label">Transfer BCA</span>
                <label><input type="radio" name="metode_pembayaran" value="BCA" required> BCA</label>
              </div>

              <div class="payment-row">
                <span class="payment-icon"><i class="fas fa-university"></i></span>
                <span class="payment-label">Transfer BSI</span>
                <label><input type="radio" name="metode_pembayaran" value="BSI" required> BSI</label>
              </div>

              <div class="payment-row">
                <span class="payment-icon"><i class="fas fa-university"></i></span>
                <span class="payment-label">Transfer BNI</span>
                <label><input type="radio" name="metode_pembayaran" value="BNI" required> BNI</label>
              </div>

              <div class="payment-row">
                <span class="payment-icon"><i class="fas fa-money-bill-wave"></i></span>
                <span class="payment-label">Bayar di Tempat</span>
                <label><input type="radio" name="metode_pembayaran" value="Cash" required> Cash</label>
              </div>

              <div class="payment-row">
                <span class="payment-icon"><i class="fab fa-gopay"></i></span>
                <span class="payment-label">GoPay</span>
                <label><input type="radio" name="metode_pembayaran" value="GoPay" required> GoPay</label>
              </div>

              <div class="payment-row">
                <span class="payment-icon"><i class="fab fa-ovo"></i></span>
                <span class="payment-label">OVO</span>
                <label><input type="radio" name="metode_pembayaran" value="OVO" required> OVO</label>
              </div>
            </div>

            <button class="btn-bayar" type="submit">Bayar <span>&#8594;</span></button>
          </form>
        </div>
      </section>
    </main>
  </div>

  <script>
    document.querySelector('.btn-bayar').addEventListener('click', function(event) {
      event.preventDefault();
      const selectedBank = document.querySelector('input[name="metode_pembayaran"]:checked');
      if (!selectedBank) {
        alert('Silakan pilih metode pembayaran terlebih dahulu.');
        return;
      }
      // Redirect to a single virtual account page regardless of bank selected
      if (['BCA', 'BSI', 'BNI'].includes(selectedBank.value)) {
        window.location.href = `/virtual-account`;
      } else {
        // Submit the form normally for other payment methods
        this.closest('form').submit();
      }
    });
  </script>
</body>
</html>
