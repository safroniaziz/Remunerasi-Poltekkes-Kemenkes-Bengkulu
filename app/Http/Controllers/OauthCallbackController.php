<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Siakad\SiakadClient;
use App\Services\Siakad\SiakadException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OauthCallbackController extends Controller
{
    public function oAuthCallback(Request $request, SiakadClient $siakad)
    {
        $token = $request->query('token');

        if (empty($token)) {
            return $this->redirectTo(route('login'));
        }

        try {
            $siakadData = $siakad->resolveOAuthToken($token);
        } catch (SiakadException $e) {
            Log::warning('oAuth SIAKAD gagal', ['error' => $e->getMessage()]);
            return $this->redirectTo(route('login'));
        }

        if (empty($siakadData['kode'])) {
            return $this->redirectTo(route('login'));
        }

        $nip  = $siakadData['kode'];
        $nama = $siakadData['name'] ?? $nip;

        // 1. Sinkronkan user tabel `users`
        $user = User::firstOrCreate(
            ['pegawai_nip' => $nip],
            [
                'nama_user' => $nama,
                'email'     => $nip . '@poltekkes-bengkulu.ac.id',
                'password'  => bcrypt(Str::random(32)),
                'is_active' => 1,
            ]
        );

        if ($user->nama_user !== $nama) {
            $user->update(['nama_user' => $nama]);
        }

        if ($user->roles->isEmpty()) {
            $user->assignRole('dosen');
        }

        // 2. Login Laravel Auth Guard
        Auth::login($user, false);

        // 3. Simpan ke $_SESSION untuk kompat kode dosen lama yg belum pakai Auth::user()
        //    TODO: hapus setelah semua R*DosenController migrasi ke Auth::user()?->pegawai_nip
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['data'] = [
            'nama'      => $siakadData['name']      ?? '',
            'kode'      => $siakadData['kode'],
            'gelar'     => $siakadData['gelar']     ?? '',
            'namatitle' => $siakadData['nametitle'] ?? '',
            'nidn'      => $siakadData['nidn']      ?? '',
        ];

        return $this->redirectTo(route('dosen.dashboard'));
    }

    /**
     * Redirect via JS supaya break out of iframe oAuth widget.
     */
    private function redirectTo(string $url): \Illuminate\Http\Response
    {
        $safeUrl = e($url);
        return response(
            "<script>
                if (window.top !== window.self) {
                    window.top.location.href = '{$safeUrl}';
                } else {
                    window.location.href = '{$safeUrl}';
                }
            </script>"
        );
    }
}
