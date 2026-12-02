<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Peserta;
use App\Models\SkemaSertifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PesertaDashboardController extends Controller
{
    public function index()
    {
        $peserta = Peserta::with('skemaSertifikasi')
            ->where('email', Auth::user()->email)
            ->firstOrFail();

        $skema = SkemaSertifikasi::all();

        return view('peserta.dashboard', compact(
            'peserta',
            'skema'
        ));
    }

    public function edit()
    {
        $peserta = Peserta::where(
            'email',
            Auth::user()->email
        )->firstOrFail();

        return view('peserta.edit', compact('peserta'));
    }

    public function update(Request $request)
    {
        $peserta = Peserta::where(
            'email',
            Auth::user()->email
        )->firstOrFail();

        $user = User::findOrFail(Auth::id());

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                Rule::unique('pesertas', 'email')
                    ->ignore($peserta->id),
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
        ]);

        $peserta->nama = $request->nama;
        $peserta->nik = $request->nik;
        $peserta->no_hp = $request->no_hp;
        $peserta->email = $request->email;
        $peserta->save();

        // Samakan nama dan email akun login.
        $user->name = $request->nama;
        $user->email = $request->email;
        $user->save();

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Data berhasil diperbarui.');
    }
}