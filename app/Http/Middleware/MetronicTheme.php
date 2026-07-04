<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\View\FileViewFinder;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class MetronicTheme
{
    /**
     * Penanda bahwa request sedang berada dalam konteks tema modern (v2).
     */
    public static bool $active = false;

    public function handle(Request $request, Closure $next): Response
    {
        self::$active = true;

        session()->reflash();

        /** @var FileViewFinder $finder */
        $finder = View::getFinder();
        $finder->prependLocation(resource_path('views/metronic_theme'));

        // Inner request dari fallback proxy tidak berawalan v2/ — pastikan
        // link paginasi tetap di bawah /v2.
        Paginator::currentPathResolver(function () {
            $path = request()->path();

            if ($path !== '/' && ! str_starts_with($path, 'v2')) {
                return url('/v2/' . $path);
            }

            return url($path);
        });

        return $next($request);
    }
}
