<?php

namespace App\Services\Siakad;

use Illuminate\Contracts\Cache\Lock;
use Illuminate\Support\Facades\Cache;

/**
 * Lock atomic untuk cegah sync paralel ke SIAKAD.
 *
 * Pakai cache driver yg support atomic lock (file / database / redis / memcached).
 * Durasi default 5 menit (cukup untuk sync 297 dosen).
 *
 * Usage:
 *   $lock = SiakadSyncLock::acquire('prodi');
 *   if (!$lock) {
 *       return redirect()->back()->with(['message' => 'Sinkronisasi sedang berjalan']);
 *   }
 *   try {
 *       // ... sync logic
 *   } finally {
 *       $lock->release();
 *   }
 */
class SiakadSyncLock
{
    public const DURATION_SECONDS = 300;

    /**
     * Acquire lock. Return Lock instance kalau sukses, null kalau sudah di-lock pihak lain.
     */
    public static function acquire(string $key, int $seconds = self::DURATION_SECONDS): ?Lock
    {
        $lock = Cache::lock("siakad:sync:{$key}", $seconds);
        return $lock->get() ? $lock : null;
    }
}
