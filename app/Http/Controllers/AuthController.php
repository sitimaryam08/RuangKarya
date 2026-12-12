<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController
{
    // PROSES LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // PERIKSA ADMIN BERDASARKAN EMAIL
        $admin = DB::table('admin')
            ->where('email', $credentials['username'])
            ->first();

        if ($admin && Hash::check($credentials['password'], $admin->password)) {

            Auth::logout();

            $request->session()->regenerate();

            session()->forget(['admin_id', 'admin_nama']);

            session([
                'admin_id' => $admin->id_admin,
                'admin_nama' => $admin->nama,
            ]);

            return redirect('/admin/beranda');
        }

        // PERIKSA PENGGUNA BERDASARKAN USERNAME
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            session()->forget(['admin_id', 'admin_nama']);

            return redirect()
                ->route('home')
                ->with('success', 'Berhasil masuk ke Ruang Karya!');
        }

        return back()
            ->withErrors([
                'username' => 'Username/email atau kata sandi salah.',
            ])
            ->onlyInput('username');
    }

    // PROSES PENDAFTARAN
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],

            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:pengguna,username',
            ],

            'email' => [
                'required',
                'email',
                'max:100',
                'unique:pengguna,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ], [
            'username.unique' => 'Nama pengguna sudah digunakan.',
            'username.alpha_dash' =>
                'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $pengguna = DB::transaction(function () use ($validated) {
            $idPengguna = ((int) Pengguna::max('id_pengguna')) + 1;

            return Pengguna::create([
                'id_pengguna' => $idPengguna,
                'nama' => $validated['nama'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'foto_profile' => 'default.png',
                'tanggal_daftar' => now()->toDateString(),
            ]);
        });

        session()->forget(['admin_id', 'admin_nama']);

        Auth::login($pengguna);

        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Pendaftaran berhasil! Selamat datang di Ruang Karya.'
            );
    }

    // PROSES LOGOUT PENGGUNA
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->forget(['admin_id', 'admin_nama']);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Kamu berhasil keluar dari Ruang Karya.');
    }
}
