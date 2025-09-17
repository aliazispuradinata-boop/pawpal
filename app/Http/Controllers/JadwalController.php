<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Penitipan;
use App\Models\JadwalPenitipan;

class JadwalController extends \Illuminate\Routing\Controller
{
    public function create($penitipan_id)
    {
        $penitipan = Penitipan::findOrFail($penitipan_id);

        // Check if jadwal already exists
        if ($penitipan->jadwalPenitipan) {
            // Redirect to payment page immediately after schedule exists
            return redirect()->route('pembayaran.create', ['penitipan_id' => $penitipan_id]);
        }

        return view('jadwal_penitipan', compact('penitipan'));
    }

    public function index()
    {
        $userId = session('user_id'); // Menggunakan session seperti di controller lainnya
        $jadwals = collect();

        if ($userId) {
            $jadwals = JadwalPenitipan::with(['penitipan', 'penitipan.pembayaran'])
                ->whereHas('penitipan', function($query) use ($userId) {
                    $query->where('user_id', $userId)
                          ->whereHas('pembayaran', function($q) {
                              $q->where('is_paid', true);
                          });
                })
                ->orderByDesc('created_at')
                ->get();
        }

        return view('jadwal_user', compact('jadwals'));
    }

    public function showPending()
    {
        $userId = session('user_id'); // Menggunakan session seperti di controller lainnya
        $penitipanList = collect();

        if ($userId) {
            $penitipanList = Penitipan::where('user_id', $userId)
                ->whereDoesntHave('jadwalPenitipan')
                ->orderByDesc('created_at')
                ->get();
        }

        return view('jadwal_penitipan', compact('penitipanList'));
    }

    public function store(Request $request, $penitipan_id)
    {
        \Log::info('JadwalController@store request data:', $request->all());

        $request->validate([
            'tanggal_penitipan' => 'required|date',
            'tanggal_pengambilan' => 'required|date|after_or_equal:tanggal_penitipan',
            'waktu_check_in' => 'required',
            'waktu_check_out' => 'required',
        ]);

        $penitipan = Penitipan::findOrFail($penitipan_id);

        // Calculate duration
        $checkin = new \DateTime($request->tanggal_penitipan);
        $checkout = new \DateTime($request->tanggal_pengambilan);
        $durasi = $checkin->diff($checkout)->days + 1;

        // Create jadwal record with correct column names
        JadwalPenitipan::create([
            'penitipan_id' => $penitipan_id,
            'tanggal_checkin' => $request->tanggal_penitipan,
            'tanggal_checkout' => $request->tanggal_pengambilan,
            'durasi_hari' => $durasi,
        ]);

        return redirect()->route('pembayaran.create', ['penitipan_id' => $penitipan_id])
                        ->with('success', 'Jadwal penitipan berhasil disimpan! Silakan pilih metode pembayaran untuk melanjutkan.');
    }
}
