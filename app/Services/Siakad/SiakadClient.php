<?php

namespace App\Services\Siakad;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Wrapper untuk API SIAKAD Poltekkes Bengkulu.
 *
 * Usage:
 *   $siakad = app(SiakadClient::class);
 *   $tahun  = $siakad->getKonfigurasi('thsms');
 *   $prodi  = $siakad->getProdi();
 *   $dosen  = $siakad->getDosen(search: 'Demsa');
 */
class SiakadClient
{
    public function __construct(
        private readonly AesEncryptor $encryptor,
        private readonly string $url,
        private readonly string $clientId,
        private readonly int $timeout,
        private readonly int $cacheTtl,
    ) {}

    /**
     * Factory via config. Dipakai oleh service container.
     */
    public static function fromConfig(): self
    {
        $clientId  = (string) config('siakad.client_id');
        $secretKey = (string) config('siakad.secret_key');
        $version   = (string) config('siakad.version');

        if ($clientId === '' || $secretKey === '') {
            throw new SiakadException(
                'SIAKAD_CLIENT_ID atau SIAKAD_SECRET_KEY belum di-set di .env'
            );
        }

        return new self(
            encryptor: new AesEncryptor($clientId, $secretKey, $version),
            url:       (string) config('siakad.url'),
            clientId:  $clientId,
            timeout:   (int) config('siakad.timeout', 30),
            cacheTtl:  (int) config('siakad.cache_ttl', 300),
        );
    }

    // ================= ENDPOINT METHODS =================

    /**
     * Ambil konfigurasi sistem.
     *
     * @param  string $key Contoh: 'thsms' (tahun akademik aktif)
     * @return array
     */
    public function getKonfigurasi(string $key = 'thsms'): array
    {
        return $this->cached(
            "siakad:config:{$key}",
            fn () => $this->call(['action' => 'config', 'key' => $key])
        );
    }

    /**
     * Data referensi (jabatan, status, dll).
     *
     * @param  string $key Pilihan: jenjang-studi | status-dosen | status-mahasiswa |
     *                      jabatan-struktural | jabatan-fungsional | ikatan-kerja |
     *                      matakuliah-wajib | matakuliah-kolompok | matakuliah-jeniskurikulum
     */
    public function getReferensi(string $key): array
    {
        return $this->cached(
            "siakad:ref:{$key}",
            fn () => $this->call(['action' => 'referensi', 'key' => $key])
        );
    }

    public function getProdi(): array
    {
        return $this->cached(
            'siakad:prodi',
            fn () => $this->call(['action' => 'prodi'])
        );
    }

    public function getRuang(): array
    {
        return $this->cached(
            'siakad:ruang',
            fn () => $this->call(['action' => 'ruang'])
        );
    }

    public function getJam(string $thsms): array
    {
        return $this->cached(
            "siakad:jam:{$thsms}",
            fn () => $this->call(['action' => 'jam', 'thsms' => $thsms])
        );
    }

    /**
     * @param  string|array $nodos Optional NIDN / list NIDN
     * @param  string       $search Optional cari nama
     */
    public function getDosen(
        string|array $nodos = '',
        string $search = '',
        int $offset = 0,
        int $limit = 100,
    ): array {
        return $this->call([
            'action' => 'dosen',
            'nodos'  => $nodos,
            'search' => $search,
            'offset' => $offset,
            'limit'  => $limit,
        ]);
    }

    /**
     * Iterator semua dosen via pagination. Yield batch per $chunk record.
     * Pakai generator supaya hemat memory untuk dataset ratusan dosen.
     *
     * @return \Generator<int, array> yields batch of dosen records
     */
    public function iterateAllDosen(int $chunk = 30): \Generator
    {
        $offset = 0;
        do {
            $body = $this->callRaw([
                'action' => 'dosen',
                'nodos'  => '',
                'search' => '',
                'offset' => $offset,
                'limit'  => $chunk,
            ]);

            $batch = $body['data'] ?? [];
            if (empty($batch)) {
                break;
            }

            yield $batch;

            $total  = (int) ($body['params']['total'] ?? 0);
            $offset += $chunk;
        } while ($total === 0 || $offset < $total);
    }

    /**
     * Seperti call() tapi return full response body (bukan hanya $body['data']).
     * Berguna untuk endpoint dengan pagination metadata.
     */
    public function callRaw(array $parameter): array
    {
        $hashed  = $this->encryptor->encrypt($parameter);
        $payload = ['client_id' => $this->clientId, 'data' => $hashed];

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'User-Agent'      => 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36',
                    'Accept-Language' => 'en-US,en;q=0.8,id;q=0.6',
                    'Cache-Control'   => 'max-age=0',
                    'Connection'      => 'keep-alive',
                ])
                ->asJson()
                ->post($this->url, $payload);
        } catch (\Throwable $e) {
            Log::warning('SIAKAD request failed', [
                'action' => $parameter['action'] ?? null,
                'error'  => $e->getMessage(),
            ]);
            throw new SiakadException("Gagal menghubungi SIAKAD: {$e->getMessage()}");
        }

        if ($response->failed()) {
            throw new SiakadException("SIAKAD HTTP {$response->status()}", response: ['raw' => $response->body()]);
        }

        $body = $response->json();
        if (!is_array($body) || !isset($body['status'])) {
            throw new SiakadException('Response SIAKAD tidak valid', response: ['raw' => $response->body()]);
        }
        if ($body['status'] !== '000') {
            throw new SiakadException("SIAKAD error: {$body['message']}", siakadStatus: (string) $body['status'], response: $body);
        }

        return $body;
    }

    public function getMatakuliah(
        string $thsms,
        string $kdjen,
        string $kdpst,
        string $search = '',
    ): array {
        return $this->call([
            'action' => 'matakuliah',
            'thsms'  => $thsms,
            'kdjen'  => $kdjen,
            'kdpst'  => $kdpst,
            'kdkmk'  => '',
            'id_mk'  => '',
            'search' => $search,
        ]);
    }

    public function getKelasPerkuliahan(
        string $thsms,
        string $kdjen,
        string $kdpst,
        string $search = '',
        string $nodos = '',
        string|array $idKls = '',
        string|array $sksMk = '',
        int $offset = 0,
        int $limit = 100,
    ): array {
        return $this->call([
            'action'       => 'kelasperkuliahan',
            'thsms'        => $thsms,
            'kdjen'        => $kdjen,
            'kdpst'        => $kdpst,
            'nodos'        => $nodos,
            'id_kls'       => $idKls,
            'kodemk'       => '',
            'kelas_kuliah' => '',
            'kelas_prodi'  => '',
            'sks_mk'       => $sksMk,
            'search'       => $search,
            'offset'       => $offset,
            'limit'        => $limit,
        ]);
    }

    /**
     * @param  string|array $idKls ID kelas (string tunggal atau array)
     */
    public function getPesertaKuliah(
        string $thsms,
        string|array $idKls,
        string $search = '',
    ): array {
        return $this->call([
            'action' => 'pesertakuliah',
            'thsms'  => $thsms,
            'id_kls' => $idKls,
            'search' => $search,
        ]);
    }

    /**
     * Ambil data absensi (presensi) perkuliahan.
     *
     * @param  string      $thsms  Tahun akademik
     * @param  string      $kdjen  Kode jenjang
     * @param  string      $kdpst  Kode prodi
     * @param  string      $idKls  Optional, filter per kelas
     * @param  string      $kodemk Optional, filter per mata kuliah
     * @param  string      $nodos  Optional, filter per dosen
     * @param  string|null $date1  Optional, rentang mulai (Y-m-d)
     * @param  string|null $date2  Optional, rentang akhir (Y-m-d)
     */
    public function getAbsensi(
        string $thsms,
        string $kdjen,
        string $kdpst,
        string $idKls = '',
        string $kodemk = '',
        string $nodos = '',
        ?string $date1 = null,
        ?string $date2 = null,
    ): array {
        return $this->call([
            'action' => 'absensi.get',
            'thsms'  => $thsms,
            'kdjen'  => $kdjen,
            'kdpst'  => $kdpst,
            'id_kls' => $idKls,
            'kodemk' => $kodemk,
            'nodos'  => $nodos,
            'date1'  => $date1 ?? '',
            'date2'  => $date2 ?? '',
            'offset' => '',
            'limit'  => '',
        ]);
    }

    /**
     * Resolve token oAuth2 SIAKAD jadi data user (NIP, nama, dll).
     * Dipanggil di callback oAuth setelah user login via widget SIAKAD.
     *
     * @return array {kode: string, name: string, nametitle: string, gelar: string, nidn: string}
     */
    public function resolveOAuthToken(string $token): array
    {
        return $this->call([
            'action' => 'oAuthToken',
            'token'  => $token,
        ]);
    }

    /**
     * Ambil presensi peserta per pertemuan.
     *
     * @param  string|array $idKls       ID kelas atau array
     * @param  int|array    $pertemuanKe Nomor pertemuan atau array
     */
    public function getAbsensiPeserta(
        string|array $idKls,
        int|array $pertemuanKe = [],
    ): array {
        return $this->call([
            'action'      => 'absensi.peserta',
            'id_kls'      => $idKls,
            'pertemuanke' => $pertemuanKe,
        ]);
    }

    // ================= CORE =================

    /**
     * Panggil API SIAKAD + decode response. Throw SiakadException kalau gagal.
     * Return hanya field 'data' dari response. Untuk raw body pakai callRaw().
     */
    public function call(array $parameter): array
    {
        return $this->callRaw($parameter)['data'] ?? [];
    }

    private function cached(string $key, \Closure $fn): array
    {
        if ($this->cacheTtl <= 0) {
            return $fn();
        }
        return Cache::remember($key, $this->cacheTtl, $fn);
    }
}
