<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showAkunSaya()
    {
        $userId = session('user_id');
        $user = null;
        $last_login = null;
        $penitipan = collect();
        $lastPenitipan = null;
        if ($userId) {
            $user = \App\Models\Regis::find($userId);
            $last_login = \App\Models\LoginLog::where('user_id', $userId)->latest('login_at')->value('login_at');
            if ($user) {
                $penitipan = \App\Models\Penitipan::where('user_id', $userId)->get();
                // Ambil penitipan terakhir user ini
                $lastPenitipan = \App\Models\Penitipan::where('user_id', $userId)->latest('created_at')->first();
            }
        }
        return view('akunsaya', compact('user', 'last_login', 'penitipan', 'lastPenitipan'));
    }

    // Method untuk logout user
    public function logout(Request $request)
    {
        // Hapus session user
        session()->forget(['user_id', 'username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil! Terima kasih telah menggunakan PawPal.');
    }
    public function showLoginForm()
    {
        return view('login');
    }
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cek admin dulu
        if (\Illuminate\Support\Facades\Auth::guard('admin')->attempt(['username' => $credentials['username'], 'password' => $credentials['password']]) ||
            \Illuminate\Support\Facades\Auth::guard('admin')->attempt(['email' => $credentials['username'], 'password' => $credentials['password']])) {
            return redirect()->route('admin.dashboard');
        }

        // Jika bukan admin, cek user biasa dari tabel regis
        $user = \App\Models\Regis::where('email', $credentials['username'])
            ->orWhere('username', $credentials['username'])
            ->first();

        if ($user && (
            \Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password)
            || $credentials['password'] === $user->password // fallback jika password belum di-hash
        )) {
            // Login sukses: simpan session dan redirect ke beranda
            session(['user_id' => $user->id, 'username' => $user->username]);

            // Catat log login ke database
            \App\Models\LoginLog::create([
                'user_id' => $user->id,
                'username' => $user->username,
                'password' => $user->password,
                'login_at' => now(),
            ]);

            return redirect()->route('beranda')->with('success', 'Login berhasil! Selamat datang di PawPal.');
        }

        return back()->withErrors(['username' => 'Username/email atau password salah']);
    }
    
    public function showRegistrationForm()
    {
        return view('regis');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:regis,email',
            'username' => 'required|string|max:255|unique:regis,username',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $user = \App\Models\Regis::create($validated);

        // Auto login after registration
        session(['user_id' => $user->id, 'username' => $user->username]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    
    public function showpenitipan2()
    {
        return view('penitipan2');
    }
    public function showjadwal()
    {
        return view('jadwal_penitipan');
    }
    public function showBeranda()
    {
        return view('beranda');
    }
    public function showkucingsaya()
    {
        $userId = session('user_id');
        $penitipan = collect();

        if ($userId) {
            $user = \App\Models\Regis::find($userId);

            if ($user) {
                // Strict filtering: only show penitipan records that belong to this user
                $penitipan = \App\Models\Penitipan::with(['jadwalPenitipan', 'pembayaran'])
                    ->where('user_id', $userId)
                    ->whereNotNull('user_id') // Ensure user_id is not null
                    ->orderByDesc('created_at')
                    ->get();
            }
        }

        return view('kucingsaya', compact('penitipan'));
    }

    public function showhubungikami()
    {
        return view('hubungikami');
    }  

    // Untuk halaman kucing
    public function showkucing()
    {
        $kucing = \App\Models\Penitipan::all();
        return view('admin_kucing', compact('kucing'));
    }

    // Untuk dashboard
    public function showdashboard()
    {
        $penitipan = \App\Models\Penitipan::all();
        return view('admin_dashboard', compact('penitipan'));
    }

    public function pembayaran()
    {
        $pembayaran = \App\Models\Penitipan::orderByDesc('id')->get();
        return view('admin_pembayaran', compact('pembayaran'));
    }

    public function showMetodePembayaran()
    {
        return view('metode_pembayaran');
    }

    public function updateTransactionId(Request $request)
    {
        $request->validate([
            'penitipan_id' => 'required|exists:penitipan,id',
            'transaction_id' => 'required|string|max:255',
        ]);

        $penitipan = \App\Models\Penitipan::find($request->penitipan_id);
        $penitipan->update(['transaction_id' => $request->transaction_id]);

        return response()->json(['success' => true, 'message' => 'ID transaksi berhasil disimpan!']);
    }

    public function updatePaymentMethod(Request $request)
    {
        $request->validate([
            'penitipan_id' => 'required|exists:penitipan,id',
            'metode_pembayaran' => 'required|string',
        ]);

        $penitipan = \App\Models\Penitipan::find($request->penitipan_id);
        $penitipan->update(['metode_pembayaran' => $request->metode_pembayaran]);

        return response()->json(['success' => true, 'message' => 'Metode pembayaran berhasil diperbarui!']);
    }
    public function storePenitipan(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = session('user_id');
        \App\Models\Penitipan::create($data);

        return redirect()->back()->with('success', 'Data penitipan berhasil disimpan!');
    }
    public function showVirtualAccount()
    {
        // Hilangkan pengecekan session untuk testing
        return view('virtual-account');
    }
     
       public function showjadwal_user()
    {
        $userId = session('user_id');
        $jadwals = collect();

        if ($userId) {
            $jadwals = \App\Models\JadwalPenitipan::with(['penitipan'])
                ->whereHas('penitipan', function($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->orderByDesc('created_at')
                ->get();
        }

        return view('jadwal_user', compact('jadwals'));
    }

}
