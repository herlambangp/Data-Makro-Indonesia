<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class GeoJsonController extends Controller
{
    /**
     * Serve GeoJSON wilayah Indonesia.
     * Cache selama 7 hari di storage/app/cache/indonesia.geojson.
     * Menggantikan api/geojson.php dari project lama.
     */
    public function index()
    {
        $cachePath = 'cache/indonesia.geojson';
        $maxAge    = 7 * 24 * 3600; // 7 hari

        // Cek apakah cache masih fresh
        if (Storage::exists($cachePath)) {
            $lastModified = Storage::lastModified($cachePath);
            if ((time() - $lastModified) < $maxAge) {
                return response(Storage::get($cachePath), 200)
                    ->header('Content-Type', 'application/json; charset=UTF-8')
                    ->header('Cache-Control', 'public, max-age=86400');
            }
        }

        // Fetch dari upstream CDN
        $urls = [
            'https://cdn.jsdelivr.net/gh/superpikar/indonesia-geojson@master/indonesia.geojson',
            'https://raw.githubusercontent.com/superpikar/indonesia-geojson/master/indonesia.geojson',
        ];

        $data = null;
        foreach ($urls as $url) {
            try {
                $response = Http::timeout(15)->withoutVerifying()->get($url);
                if ($response->successful()) {
                    $data = $response->body();
                    break;
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        if ($data) {
            // Simpan ke cache
            if (!Storage::exists('cache')) {
                Storage::makeDirectory('cache');
            }
            Storage::put($cachePath, $data);

            return response($data, 200)
                ->header('Content-Type', 'application/json; charset=UTF-8')
                ->header('Cache-Control', 'public, max-age=86400');
        }

        return response()->json([
            'error' => 'Could not fetch GeoJSON from upstream sources.',
        ], 503);
    }
}
