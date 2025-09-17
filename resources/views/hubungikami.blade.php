<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PawPal – Beranda</title>
  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="./css/hubungikami.css"/>
  <!-- Font Awesome CDN (untuk icon) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
</head>
<body class="min-h-screen text-[var(--pp-dark)]">
  <div class="flex">
    <!-- Sidebar -->
    <aside class="w-60 min-h-screen bg-white/80 backdrop-blur-md border-r border-black/5 px-4 py-6 flex flex-col gap-8 fixed left-0 top-0 z-30">
      <div class="flex items-center gap-3 mb-2">
        <img src="./asset/logo.jpg" alt="Logo PawPal" class="w-10 h-10 object-contain" />
        <span class="pawpal-title">PawPal</span>
      </div>
      <nav class="flex-1">
        <ul class="flex flex-col gap-2 text-sm">
          <li>
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[var(--pp-card)] font-semibold hover:bg-[var(--pp-primary)] hover:text-white transition">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v10h-5V14H11v7H6V11H3l9-8z"/></svg>
              Beranda
            </a>
          </li>
          <li>
            <a href="{{ route('penitipan2') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[var(--pp-card)] transition">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5z"/></svg>
              Mulai Penitipan
            </a>
          </li>
          <li>
            <a href="{{ route('kucingsaya') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[var(--pp-card)] transition">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/></svg>
              Kucing Saya
            </a>
          </li>
          <li>
        </ul>
      </nav>
      <div class="text-xs text-black/60 mt-4">© PawPal</div>
    </aside>

    <!-- Content -->
    <main class="flex-1 min-h-screen">
      <!-- Topbar -->
      <header class="h-16 bg-white/80 backdrop-blur-md border-b border-black/5 flex items-center justify-end px-6 sticky top-0 z-20">
        <a href="#" class="flex items-center gap-3 ml-auto">
          <div class="w-10 h-10 rounded-full border border-black/20 grid place-items-center">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6v2h-16v-2z"/></svg>
          </div>
          <span class="font-medium">Akun Saya</span>
        </a>
      </header>

      <!-- Hubungi Kami Section -->
      <section class="p-8 flex justify-center items-center min-h-[80vh]">
        <div class="contact-container">
          <h2>Hubungi Kami</h2>
          <p>Tim kami siap membantu Anda 24/7. Jangan ragu untuk menghubungi kami kapan saja untuk konsultasi, reservasi, atau keadaan darurat.</p>
          <div class="contact-box">
            <div class="contact-item">
              <i class="fas fa-phone"></i>
              <div>
                <div class="contact-label">Telepon</div>
                <div class="contact-value">+62 ********<br>+62 ********</div>
              </div>
            </div>
            <div class="contact-item">
              <i class="fab fa-instagram"></i>
              <div>
                <div class="contact-label">Instagram</div>
                <div class="contact-value">
                  <a href="https://www.instagram.com/pawpal.etc?igsh=MnBocDZrZmNoZGdx" target="_blank" style="color:#A855F7;text-decoration:underline;">
                    pawpal.app
                  </a>
                </div>
              </div>
            </div>
            <div class="contact-item">
              <i class="fas fa-envelope"></i>
              <div>
                <div class="contact-label">Email</div>
                <div class="contact-value">Pawpal@gmail.com</div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
