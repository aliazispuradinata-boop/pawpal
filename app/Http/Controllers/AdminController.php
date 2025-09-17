<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penitipan;
use App\Models\Regis;

class AdminController extends Controller
{
    public function __construct()
    {
        // Middleware is applied at route level with 'admin.only'
    }

    // Tambah data penitipan
    public function addPenitipan(Request $request)
    {
        $validated = $request->validate([
            'nama_kucing' => 'required',
            'ras_kucing' => 'required',
            'nama_pemilik' => 'required',
            'email_pemilik' => 'required|email',
            'telepon_pemilik' => 'required',
            'tanggal_penitipan' => 'required',
            'tanggal_pengambilan' => 'required',
            'durasi_penginapan' => 'required|integer|min:1',
            'status_penitipan' => 'required|boolean',
        ]);
        Penitipan::create($validated);
        return redirect()->route('admin.dashboard')->with('success', 'Data penitipan berhasil ditambah');
    }

    // Edit data penitipan
    public function editPenitipan(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kucing' => 'required',
            'ras_kucing' => 'required',
            'nama_pemilik' => 'required',
            'email_pemilik' => 'required|email',
            'telepon_pemilik' => 'required',
            'tanggal_penitipan' => 'required',
            'tanggal_pengambilan' => 'required',
            'durasi_penginapan' => 'required|integer|min:1',
            'status_penitipan' => 'required|boolean',
        ]);
        $penitipan = Penitipan::findOrFail($id);
        $penitipan->update($validated);
        return redirect()->route('admin.dashboard')->with('success', 'Data penitipan berhasil diupdate');
    }

    // Hapus data penitipan
    public function deletePenitipan($id)
    {
        $penitipan = Penitipan::findOrFail($id);
        $penitipan->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Data penitipan berhasil dihapus');
    }
    public function dashboard()
    {
        $totalKucing = Penitipan::count();
        $totalPemilik = Penitipan::distinct('email_pemilik')->count('email_pemilik');
        $totalJadwal = Penitipan::count();
        $penitipan = Penitipan::with('jadwalPenitipan')->get();
        return view('admin_dashboard', compact('totalKucing', 'totalPemilik', 'totalJadwal', 'penitipan'));
    }

    public function daftarKucing()
    {
        $kucing = Penitipan::all();
        return view('admin_kucing', compact('kucing'));
    }

    public function daftarPemilik()
    {
        $pemilik = Penitipan::select('nama_pemilik', 'email_pemilik', 'telepon_pemilik', 'alamat_pemilik')
            ->groupBy('email_pemilik', 'nama_pemilik', 'telepon_pemilik', 'alamat_pemilik')
            ->get();
        // Hitung kunjungan
        foreach ($pemilik as $p) {
            $p->kunjungan = Penitipan::where('email_pemilik', $p->email_pemilik)->count();
        }
        return view('admin_pemilik', compact('pemilik'));
    }

    public function jadwalPenitipan()
    {
        // Jadwal feature removed as per user request
        abort(404);
    }
    public function pembayaran()
    {
        $pembayaran = \App\Models\Pembayaran::with('penitipan.jadwalPenitipan')->orderByDesc('id')->get();
        $totalBulanIni = \App\Models\Pembayaran::where('is_paid', true)->whereMonth('created_at', now()->month)->sum('total_biaya');
        return view('admin_pembayaran', compact('pembayaran', 'totalBulanIni'));
    }

    public function markAsPaid($id)
    {
        $pembayaran = \App\Models\Pembayaran::findOrFail($id);
        $pembayaran->update([
            'is_paid' => true,
            'paid_at' => now()
        ]);

        // Update related penitipan status to 'lunas'
        $penitipan = $pembayaran->penitipan;
        if ($penitipan) {
            $penitipan->status = 'lunas';
            $penitipan->save();
        }

        return redirect()->route('admin.pembayaran')->with('success', 'Pembayaran berhasil ditandai sebagai lunas dan status kucing diperbarui');
    }

    public function markAllPendingAsPaid()
    {
        $pendingPembayaran = \App\Models\Pembayaran::where('is_paid', false)->get();
        foreach ($pendingPembayaran as $pembayaran) {
            $pembayaran->update([
                'is_paid' => true,
                'paid_at' => now()
            ]);

            // Update related penitipan status to 'lunas'
            $penitipan = $pembayaran->penitipan;
            if ($penitipan) {
                $penitipan->status = 'lunas';
                $penitipan->save();
            }
        }

        return redirect()->route('admin.pembayaran')->with('success', 'Semua pembayaran pending berhasil ditandai sebagai lunas dan status kucing diperbarui');
    }

    public function deletePemilik($email)
    {
        // Delete all penitipan records for this owner
        Penitipan::where('email_pemilik', $email)->delete();
        return redirect()->route('admin.pemilik')->with('success', 'Data pemilik berhasil dihapus');
    }

    public function deleteJadwal($id)
    {
        $jadwal = Penitipan::findOrFail($id);
        $jadwal->delete();
        return redirect()->route('admin.jadwal')->with('success', 'Data jadwal berhasil dihapus');
    }

    public function deletePembayaran($id)
    {
        $pembayaran = Penitipan::findOrFail($id);
        $pembayaran->delete();
        return redirect()->route('admin.pembayaran')->with('success', 'Data pembayaran berhasil dihapus');
    }
    // Remove these methods from controller, they belong to model
}
