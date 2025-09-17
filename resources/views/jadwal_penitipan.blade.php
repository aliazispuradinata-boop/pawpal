@extends('layout.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/jadwalpenitipan.css') }}">

<div class="container">
    <h1>Jadwal Penitipan</h1>
    <form method="POST" action="{{ route('jadwal.store', $penitipan->id) }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label for="tanggal_penitipan">Tanggal check-in*</label>
                <input type="date" id="tanggal_penitipan" name="tanggal_penitipan" value="{{ old('tanggal_penitipan') }}" required min="{{ date('Y-m-d') }}" max="2099-12-31">
            </div>
            <div class="form-group">
                <label for="tanggal_pengambilan">Tanggal check-out*</label>
                <input type="date" id="tanggal_pengambilan" name="tanggal_pengambilan" value="{{ old('tanggal_pengambilan') }}" required min="{{ date('Y-m-d') }}" max="2099-12-31">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="waktu_check_in">Waktu check-in</label>
                <input type="time" id="waktu_check_in" name="waktu_check_in" value="{{ old('waktu_check_in', '09:00') }}">
            </div>
            <div class="form-group">
                <label for="waktu_check_out">Waktu check-out</label>
                <input type="time" id="waktu_check_out" name="waktu_check_out" value="{{ old('waktu_check_out', '15:00') }}">
            </div>
        </div>
        <div class="service-section">
            <h3>Pilihan Layanan</h3>
            <label>Durasi Penginapan</label>
            <div class="form-row">
                <button type="button" id="decrease">-</button>
                <input type="number" id="durasi_penginapan" name="durasi_penginapan" value="{{ old('durasi_penginapan', 1) }}" min="1" max="90" readonly>
                <button type="button" id="increase">+</button>
                <span>hari (maksimal 90)</span>
            </div>
            <p>Total biaya penitipan: <strong>Rp <span id="total_biaya">40.000</span></strong></p>
            <div class="service-description">
                <div>
                    <strong>Penitipan Harian + Makan</strong><br>
                    Tempat tinggal nyaman, makan 2x sehari, dan laporan harian untuk semua jenis kucing
                </div>
                <div><strong>Rp 40.000/hari</strong></div>
            </div>
            <div class="checkbox-group">
                <label><input type="checkbox" name="layanan_grooming"> Grooming</label>
                <label><input type="checkbox" name="layanan_kesehatan"> Perawatan Kesehatan</label>
            </div>
        </div>
        <button type="submit" class="submit-btn">SELANJUTNYA</button>
    </form>
</div>

<script>
    const decreaseBtn = document.getElementById('decrease');
    const increaseBtn = document.getElementById('increase');
    const durasiInput = document.getElementById('durasi_penginapan');
    const totalBiayaSpan = document.getElementById('total_biaya');
    const hargaPerHari = 40000;

    const tanggalPenitipan = document.getElementById('tanggal_penitipan');
    const tanggalPengambilan = document.getElementById('tanggal_pengambilan');

    function updateTotal() {
        const total = hargaPerHari * parseInt(durasiInput.value);
        totalBiayaSpan.textContent = total.toLocaleString('id-ID');
    }

    function updateDurasi() {
        if (tanggalPenitipan.value && tanggalPengambilan.value) {
            const dateIn = new Date(tanggalPenitipan.value);
            const dateOut = new Date(tanggalPengambilan.value);
            let durasi = Math.floor((dateOut - dateIn) / (1000 * 60 * 60 * 24)) + 1;
            if (durasi < 1) durasi = 1;
            if (durasi > 90) durasi = 90;
            durasiInput.value = durasi;
            updateTotal();
        }
    }

    decreaseBtn.addEventListener('click', () => {
        let currentValue = parseInt(durasiInput.value);
        if (currentValue > 1) {
            durasiInput.value = currentValue - 1;
            updateTotal();
        }
    });

    increaseBtn.addEventListener('click', () => {
        let currentValue = parseInt(durasiInput.value);
        if (currentValue < 90) {
            durasiInput.value = currentValue + 1;
            updateTotal();
        }
    });

    tanggalPenitipan.addEventListener('change', () => {
        if (tanggalPenitipan.value) {
            tanggalPengambilan.min = tanggalPenitipan.value;
            if (tanggalPengambilan.value < tanggalPenitipan.value) {
                tanggalPengambilan.value = tanggalPenitipan.value;
            }
            updateDurasi();
        }
    });

    tanggalPengambilan.addEventListener('change', () => {
        updateDurasi();
    });

    // Disable past dates for check-in and check-out
    const today = new Date().toISOString().split('T')[0];
    tanggalPenitipan.setAttribute('min', today);
    tanggalPengambilan.setAttribute('min', today);

    updateDurasi();
</script>
@endsection
</body>
</html>
