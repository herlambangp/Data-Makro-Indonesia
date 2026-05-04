<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BpsProxyController extends Controller
{
    /**
     * Proxy request ke BPS Web API.
     * Menggantikan api/proxy.php dari project lama.
     */
    public function proxy(Request $request)
    {
        $model  = $request->query('model', '');
        $domain = $request->query('domain', '0000');
        $page   = $request->query('page', '1');
        $id     = $request->query('id', '');
        $type   = $request->query('type', '');
        $lang   = $request->query('lang', 'ind');

        $apiKey  = config('bps.api_key');
        $baseUrl = config('bps.base_url');

        // Bangun URL berdasarkan model yang diminta
        $url = match ($model) {
            'pressrelease'        => "{$baseUrl}/list/model/pressrelease/domain/{$domain}/lang/{$lang}/key/{$apiKey}/page/{$page}/",
            'pressrelease_detail' => "{$baseUrl}/view/id/{$id}/domain/{$domain}/lang/{$lang}/key/{$apiKey}/",
            'statictable'         => $id
                                        ? "{$baseUrl}/view/id/{$id}/domain/{$domain}/lang/{$lang}/key/{$apiKey}/"
                                        : "{$baseUrl}/list/model/statictable/domain/{$domain}/lang/{$lang}/key/{$apiKey}/page/{$page}/",
            'datacontent'         => $id
                                        ? "{$baseUrl}/list/model/datacontent/id/{$id}/domain/{$domain}/lang/{$lang}/key/{$apiKey}/"
                                        : null,
            'subject'             => "{$baseUrl}/list/model/subject/domain/{$domain}/lang/{$lang}/key/{$apiKey}/page/{$page}/",
            'domain'              => "{$baseUrl}/domain/type/" . ($type ?: 'prov') . "/key/{$apiKey}/",
            'publication'         => "{$baseUrl}/list/model/publication/domain/{$domain}/lang/{$lang}/key/{$apiKey}/page/{$page}/",
            'infographic'         => "{$baseUrl}/list/model/infographic/domain/{$domain}/lang/{$lang}/key/{$apiKey}/page/{$page}/",
            default               => null,
        };

        if (!$url) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Unknown model: ' . $model,
            ], 400);
        }

        try {
            $response = Http::timeout(config('bps.timeout'))
                ->withoutVerifying()
                ->withUserAgent('StatistikIndonesia/1.0')
                ->get($url);

            return response($response->body(), $response->status())
                ->header('Content-Type', 'application/json; charset=UTF-8')
                ->header('Access-Control-Allow-Origin', '*');

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'Error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
