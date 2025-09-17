<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penitipan;

class AdminKucingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data penitipan dengan relasi jadwal_penitipan dan pembayaran
        $kucing = Penitipan::with(['jadwalPenitipan', 'pembayaran'])->get();
        // Panggil view dengan folder, sesuai file: resources/views/admin_kucing.index.blade.php
        return view('admin_kucing', ['kucing' => $kucing]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kucing = Penitipan::findOrFail($id);
        $kucing->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Data kucing berhasil dihapus');
    }
}
