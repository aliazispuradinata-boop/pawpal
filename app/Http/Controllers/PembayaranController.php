<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penitipan;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    public function showVirtualAccount($penitipan_id = null)
    {
        if ($penitipan_id) {
            // Get virtual account data from database
            $penitipan = Penitipan::with(['jadwalPenitipan', 'pembayaran'])->findOrFail($penitipan_id);

            if (!$penitipan->pembayaran) {
                return redirect()->route('pembayaran.create', $penitipan_id)
                               ->with('error', 'Silakan pilih metode pembayaran terlebih dahulu.');
            }

            $pembayaran = $penitipan->pembayaran;
            // Recalculate total biaya from latest schedule to ensure VA reflects updated price
            if ($penitipan->jadwalPenitipan) {
                $recalculated = 40000 * $penitipan->jadwalPenitipan->durasi_hari;
                if ((float) $pembayaran->total_biaya !== (float) $recalculated) {
                    // Persist updated price so all views (admin/user) are consistent
                    $pembayaran->total_biaya = $recalculated;
                    $pembayaran->save();
                }
                $totalBiaya = $recalculated;
            } else {
                $totalBiaya = $pembayaran->total_biaya;
            }

            $virtualAccount = [
                'number' => $pembayaran->virtual_account_number,
                'bank' => $pembayaran->virtual_account_bank,
                'expiry' => $pembayaran->virtual_account_expiry,
            ];

            return view('virtual-account', [
                'virtual_account' => $virtualAccount,
                'total_biaya' => $totalBiaya,
                'penitipan' => $penitipan,
                'pembayaran' => $pembayaran,
            ]);
        } else {
            // Fallback to session data for backward compatibility
            $virtualAccount = session('virtual_account', [
                'number' => '1234567890',
                'bank' => 'BCA',
                'expiry' => now()->addDays(1),
            ]);
            $totalBiaya = session('total_biaya', 40000);

            return view('virtual-account', [
                'virtual_account' => $virtualAccount,
                'total_biaya' => $totalBiaya,
            ]);
        }
    }

    public function create($penitipan_id)
    {
        $penitipan = Penitipan::with(['jadwalPenitipan'])->findOrFail($penitipan_id);

        // Check if jadwal exists
        if (!$penitipan->jadwalPenitipan) {
            return redirect()->route('jadwal.create', $penitipan_id)
                            ->with('error', 'Silakan lengkapi jadwal penitipan terlebih dahulu.');
        }

        // Check if pembayaran already exists
        if ($penitipan->pembayaran) {
            return redirect()->route('kucingsaya')
                            ->with('success', 'Penitipan sudah lengkap!');
        }

        // Calculate total cost (40,000 per day)
        $total_biaya = 40000 * $penitipan->jadwalPenitipan->durasi_hari;

        return view('pembayaran', compact('penitipan', 'total_biaya'));
    }

    public function store(Request $request, $penitipan_id)
    {
        $request->validate([
            'metode_pembayaran' => 'required',
        ]);

        $penitipan = Penitipan::with(['jadwalPenitipan'])->findOrFail($penitipan_id);

        // Calculate total cost
        $total_biaya = 40000 * $penitipan->jadwalPenitipan->durasi_hari;

        // Generate virtual account if needed
        $virtualAccount = null;
        if (in_array($request->metode_pembayaran, ['BCA', 'BSI', 'BNI'])) {
            $virtualAccount = $this->generateVirtualAccount($request->metode_pembayaran);
        }

        // Create pembayaran record
        $pembayaran = Pembayaran::create([
            'penitipan_id' => $penitipan_id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'total_biaya' => $total_biaya,
            'is_paid' => false,
            'transaction_id' => $request->transaction_id ?? null,
            'virtual_account_number' => $virtualAccount['number'] ?? null,
            'virtual_account_bank' => $virtualAccount['bank'] ?? null,
            'virtual_account_expiry' => $virtualAccount['expiry'] ?? null,
        ]);

        if ($virtualAccount) {
            // Store virtual account data and total biaya in session before redirect
            session()->put('virtual_account', $virtualAccount);
            session()->put('total_biaya', $total_biaya);
            return redirect()->route('virtual.account', ['penitipan_id' => $penitipan_id]);
        }

        return redirect()->route('kucingsaya')
                        ->with('success', 'Penitipan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    private function generateVirtualAccount($bank)
    {
        $number = rand(1000000000, 9999999999);
        $expiry = now()->addDays(1);

        return [
            'number' => $number,
            'bank' => $bank,
            'expiry' => $expiry,
        ];
    }
}
