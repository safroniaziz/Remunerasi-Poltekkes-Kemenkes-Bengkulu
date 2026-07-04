<?php

    use Illuminate\Support\Facades\Route;

    function set_active($uri, $output = 'active')
    {
        if( is_array($uri) ) {
        foreach ($uri as $u) {
            if (Route::is($u)) {
            return $output;
            }
        }
        } else {
            if (Route::is($uri)){
                return $output;
            }
        }
    }

    function metronic_active()
    {
        return \App\Http\Middleware\MetronicTheme::$active || request()->is('v2/*');
    }

    /**
     * Ambil path aplikasi dari APP_URL (mis. /public saat deploy di subfolder).
     */
    function app_base_path(): string
    {
        $path = parse_url(config('app.url'), PHP_URL_PATH) ?: '';

        return rtrim($path, '/');
    }

    /**
     * Hilangkan base path APP_URL agar /public/manajemen_x → /manajemen_x.
     */
    function strip_app_base_path(string $path): string
    {
        $basePath = app_base_path();

        if ($basePath !== '' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }

        return $path === '' ? '/' : $path;
    }

    function route_metronic($name, $parameters = [], $absolute = true)
    {
        // Normalisasi prefix lama metronic. → v2.
        if (str_starts_with($name, 'metronic.')) {
            $name = 'v2.' . substr($name, strlen('metronic.'));
        }

        if (str_starts_with($name, 'v2.')) {
            return route($name, $parameters, $absolute);
        }

        $v2Name = 'v2.' . $name;

        if (metronic_active()) {
            if (Route::has($v2Name)) {
                return route($v2Name, $parameters, $absolute);
            }

            $url = route($name, $parameters, $absolute);
            $path = strip_app_base_path(parse_url($url, PHP_URL_PATH) ?: '/');
            $query = parse_url($url, PHP_URL_QUERY);
            $v2Url = url('/v2' . ($path === '/' ? '' : $path));

            return $query ? $v2Url . '?' . $query : $v2Url;
        }

        return route($name, $parameters, $absolute);
    }

    function url_metronic($path)
    {
        $path = ltrim($path, '/');

        if (metronic_active()) {
            return url('/v2/' . $path);
        }

        return url('/' . $path);
    }

    function redirect_metronic($route, $parameters = [], $status = 302, $headers = [])
    {
        return redirect()->to(route_metronic($route, $parameters), $status, $headers);
    }
?>
