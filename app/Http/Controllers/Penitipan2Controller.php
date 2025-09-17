<?php

namespace App\Http\Controllers;

use App\Models\Penitipan;
use App\Models\JadwalPenitipan;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Http\Request;

class Penitipan2Controller extends Controller
{
    public function store(Request $request)
    {
        // Validasi data cat/owner only
        $validated = $request->validate([
            'nama_pemilik' => 'required',
            'telepon_pemilik' => 'required',
            'email_pemilik' => 'required|email',
            'alamat_pemilik' => 'required',
            'ras_kucing' => 'required',
            'nama_kucing' => 'required',
            'usia_kucing' => 'required',
            'berat_kucing' => 'required',
            'gender_kucing' => 'required',
            'foto_kucing' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('foto_kucing')) {
            $path = $request->file('foto_kucing')->store('kucing', 'public');
            $validated['foto_kucing'] = $path;
        }

        // Process data to match database schema
        // Extract numeric value from usia_kucing (e.g., "2tahun" -> 2)
        if (preg_match('/(\d+)/', $validated['usia_kucing'], $matches)) {
            $validated['usia_kucing'] = (int) $matches[1];
        } else {
            $validated['usia_kucing'] = null;
        }

        // Extract numeric value from berat_kucing (e.g., "2kg" -> 2.00)
        if (preg_match('/(\d+(?:\.\d+)?)/', $validated['berat_kucing'], $matches)) {
            $validated['berat_kucing'] = (float) $matches[1];
        } else {
            $validated['berat_kucing'] = null;
        }

        // Convert gender to lowercase to match enum values
        $validated['gender_kucing'] = strtolower($validated['gender_kucing']);

        // Set default status to match enum values
        $validated['status'] = 'pending';

        // Add user_id - create user if doesn't exist
        $userId = session('user_id');
        if (!$userId || !User::find($userId)) {
            $user = User::firstOrCreate(
                ['email' => 'test@example.com'],
                [
                    'name' => 'Test User',
                    'password' => bcrypt('password')
                ]
            );
            $userId = $user->id;
            session(['user_id' => $userId]);
        }
        $validated['user_id'] = $userId;

        // Create penitipan record (cat/owner data only)
        $penitipan = Penitipan::create($validated);

        // Redirect to jadwal form
        return redirect()->route('jadwal.create', ['penitipan_id' => $penitipan->id])
                        ->with('success', 'Data kucing berhasil disimpan! Silakan atur jadwal penitipan.');
    }



    /**
     * Halaman daftar kucing saya
     */
    public function index()
    {
        $userId = session('user_id');
        $penitipan = collect();

        if ($userId) {
            $penitipan = Penitipan::where('user_id', $userId)->get();
        }

        return view('penitipan.index', compact('penitipan'));
    }

    /**
     * Confirm payment for penitipan
     */
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'penitipan_id' => 'required|exists:penitipan,id',
        ]);

        $penitipan = Penitipan::find($request->penitipan_id);

        if ($penitipan) {
            // Update payment status
            $penitipan->pembayaran()->update(['is_paid' => true]);
            $penitipan->update(['status' => 'lunas']);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dikonfirmasi!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Penitipan tidak ditemukan!'
        ]);
    }

    /**
     * Show foto kucing
     */
    public function showFotoKucing($id)
    {
        $penitipan = Penitipan::findOrFail($id);

        // Check if foto_kucing is a file path or binary data
        if ($penitipan->foto_kucing && file_exists(storage_path('app/public/' . $penitipan->foto_kucing))) {
            // It's a file path, serve from storage
            return response()->file(storage_path('app/public/' . $penitipan->foto_kucing));
        } elseif ($penitipan->foto_kucing) {
            // It might be binary data, serve as blob
            return response($penitipan->foto_kucing)->header('Content-Type', 'image/jpeg');
        }

        // Default placeholder if no image
        abort(404);
    }
}
