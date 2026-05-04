<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class IndustryController extends Controller
{
    // Subjects IDs di BPS API untuk Industri Besar & Sedang
    const SUBJECT_IBS = 13; // Industri Besar dan Sedang

    // Variable IDs yang ingin ditampilkan
    const VAR_PRODUKSI   = 2178; // Nilai Produksi (Miliar Rp)
    const VAR_PERUSAHAAN = 2175; // Jumlah Perusahaan
    const VAR_TENAGA     = 2176; // Tenaga Kerja

    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('BPS_BASE_URL', 'https://webapi.bps.go.id/v1/api'), '/');
        $this->apiKey  = env('BPS_API_KEY', '');
    }

    /**
     * Halaman utama dashboard Industri
     */
    public function index()
    {
        $summary   = $this->getSummary();
        $yearlyData = $this->getYearlyTrend();
        $provinces  = $this->getProvinceData();

        return view('industry.index', compact('summary', 'yearlyData', 'provinces'));
    }

    /**
     * Ambil data ringkasan (produksi, perusahaan, tenaga kerja) nasional tahun terbaru
     */
    private function getSummary(): array
    {
        return Cache::remember('bps.industry.summary', now()->addHours(3), function () {
            $default = ['produksi' => null, 'perusahaan' => null, 'tenaga_kerja' => null, 'tahun' => null];

            try {
                // Gunakan endpoint statictable untuk mendapatkan data ringkasan IBS
                $resp = Http::timeout(15)->get("{$this->baseUrl}/statictable", [
                    'key'     => $this->apiKey,
                    'lang'    => 'ind',
                    'domain'  => '0000',   // nasional
                    'var'     => self::VAR_PRODUKSI,
                    'th'      => '',       // tahun terbaru
                    'page'    => 1,
                    'turId'   => self::SUBJECT_IBS,
                ]);

                if (!$resp->successful()) return $default;

                $data = $resp->json();
                // BPS wraps data di key 'data'
                return array_merge($default, [
                    'produksi'    => $data['data'][1] ?? null,
                    'tahun'       => $data['data'][0] ?? null,
                ]);

            } catch (\Exception $e) {
                logger()->error('BPS Industry summary error: ' . $e->getMessage());
                return $default;
            }
        });
    }

    /**
     * Ambil tren tahunan nilai produksi industri nasional (untuk chart)
     */
    private function getYearlyTrend(): array
    {
        return Cache::remember('bps.industry.yearly', now()->addHours(3), function () {
            try {
                $resp = Http::timeout(15)->get("{$this->baseUrl}/datacontent", [
                    'key'    => $this->apiKey,
                    'lang'   => 'ind',
                    'domain' => '0000',
                    'var'    => self::VAR_PRODUKSI,
                ]);

                if (!$resp->successful()) return [];

                $raw = $resp->json('datacontent') ?? [];
                $out = [];
                foreach ($raw as $key => $val) {
                    // key format: "varId9999" dimana 9999 adalah tahun
                    if (preg_match('/(\d{4})$/', $key, $m)) {
                        $out[$m[1]] = $val;
                    }
                }
                ksort($out);
                return $out;

            } catch (\Exception $e) {
                logger()->error('BPS Industry yearly error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Ambil data per provinsi untuk tabel ranking
     */
    private function getProvinceData(): array
    {
        return Cache::remember('bps.industry.provinces', now()->addHours(3), function () {
            try {
                $resp = Http::timeout(15)->get("{$this->baseUrl}/list", [
                    'key'    => $this->apiKey,
                    'lang'   => 'ind',
                    'model'  => 'wilayah',
                    'domain' => '0000',
                ]);

                if (!$resp->successful()) return [];

                $wilayah = $resp->json('data') ?? [];
                $result  = [];

                foreach ($wilayah as $prov) {
                    $kode = $prov['kode'] ?? '';
                    if (strlen($kode) !== 4) continue; // hanya level provinsi (4 digit)

                    $result[] = [
                        'kode' => $kode,
                        'nama' => $prov['nama'] ?? '-',
                    ];
                }

                return $result;

            } catch (\Exception $e) {
                logger()->error('BPS Province list error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * API endpoint — kembalikan data industri dalam JSON (untuk chart JS)
     */
    public function apiData(Request $request)
    {
        $var    = $request->query('var', self::VAR_PRODUKSI);
        $domain = $request->query('domain', '0000');

        $data = Cache::remember("bps.industry.api.{$var}.{$domain}", now()->addHours(2), function () use ($var, $domain) {
            try {
                $resp = Http::timeout(15)->get("{$this->baseUrl}/datacontent", [
                    'key'    => $this->apiKey,
                    'lang'   => 'ind',
                    'domain' => $domain,
                    'var'    => $var,
                ]);

                return $resp->successful() ? $resp->json() : [];
            } catch (\Exception $e) {
                return [];
            }
        });

        return response()->json($data);
    }
}
