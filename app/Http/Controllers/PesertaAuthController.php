<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Peserta;
use App\Models\SkemaSertifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PesertaAuthController extends Controller
{
    public function register()
    {
        $skema = SkemaSertifikasi::all();

        return view('auth.register', compact('skema'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nik' => 'required|string|max:5|unique:pesertas,nik',
            'email' => [
                'required',
                'email',
                Rule::unique('pesertas', 'email'),
                Rule::unique('users', 'email'),
            ],
            'no_hp' => 'required|string|max:13',
            'skema_sertifikasi_id' =>
            'required|exists:skema_sertifikasis,id',
            'password' => 'required|min:8|confirmed',
        ]);

        // Simpan data peserta baru.
        $peserta = new Peserta();
        $peserta->nama = $request->nama;
        $peserta->nik = $request->nik;
        $peserta->email = $request->email;
        $peserta->no_hp = $request->no_hp;
        $peserta->skema_sertifikasi_id =
            $request->skema_sertifikasi_id;
        $peserta->save();

        // Buat akun untuk login peserta.
        $user = new User();
        $user->name = $request->nama;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->is_admin = false;
        $user->save();

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('peserta.dashboard')
            ->with('success', 'Registrasi berhasil.');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $user = Auth::user();

        // Akun admin tidak boleh login sebagai peserta.
        if (
            $user->is_admin ||
            !Peserta::where('email', $user->email)->exists()
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun ini bukan akun peserta.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('peserta.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('peserta.login');
    }
}
