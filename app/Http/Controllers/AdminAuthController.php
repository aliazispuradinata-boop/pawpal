<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin_login');
    }

    public function login(Request $request)
    {
        // Temporarily allow admin login without password check for free access
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'nullable|string',
        ]);

        $admin = \App\Models\Admin::where('username', $credentials['username'])
            ->orWhere('email', $credentials['username'])
            ->first();

        if ($admin) {
            // Log in the admin user directly without password verification
            Auth::guard('admin')->login($admin);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username/email tidak ditemukan');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect(route('admin.login'));
    }

    // Menghapus semua fitur user management yang tidak diperlukan
    // User akan login langsung menggunakan akun di database regis melalui AuthController

    // Contoh benar:
    // $pembayaran = \App\Models\Penitipan::whereMonth('tanggal_penitipan', 9)->orderByDesc('id')->get();
}
