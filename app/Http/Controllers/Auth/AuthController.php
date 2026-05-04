<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('industry.index');
        }
        return view('auth.login');
    }

    // ─────────────────────────────────────────────
    //  GOOGLE OAuth
    // ─────────────────────────────────────────────

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::updateOrCreate(
                [
                    'provider'    => 'google',
                    'provider_id' => $googleUser->getId(),
                ],
                [
                    'name'              => $googleUser->getName(),
                    'email'             => $googleUser->getEmail(),
                    'avatar'            => $googleUser->getAvatar(),
                    'email_verified_at' => now(),
                ]
            );

            Auth::login($user, true);
            return redirect()->route('industry.index');

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal login dengan Google: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────
    //  BPS SSO (Keycloak OpenID Connect)
    // ─────────────────────────────────────────────

    public function redirectToBpsSso(Request $request)
    {
        $clientId = config('services.bps_sso.client_id');

        if (empty($clientId)) {
            return redirect()->route('login')
                ->with('error', 'SSO BPS belum dikonfigurasi. Client ID belum diisi.');
        }

        $params = http_build_query([
            'client_id'     => $clientId,
            'redirect_uri'  => config('services.bps_sso.redirect'),
            'response_type' => 'code',
            'scope'         => 'openid profile-pegawai',
        ]);

        $authUrl = 'https://sso.bps.go.id/auth/realms/pegawai-bps/protocol/openid-connect/auth?' . $params;

        return redirect()->away($authUrl);
    }

    public function handleBpsCallback(Request $request)
    {
        if (!$request->query('code')) {
            return redirect()->route('login')
                ->with('error', 'Login SSO BPS dibatalkan.');
        }

        try {
            // Exchange code → token
            $tokenResponse = Http::asForm()
                ->withoutVerifying()
                ->post('https://sso.bps.go.id/auth/realms/pegawai-bps/protocol/openid-connect/token', [
                    'grant_type'    => 'authorization_code',
                    'client_id'     => config('services.bps_sso.client_id'),
                    'client_secret' => config('services.bps_sso.client_secret'),
                    'redirect_uri'  => config('services.bps_sso.redirect'),
                    'code'          => $request->query('code'),
                ]);

            if (!$tokenResponse->successful()) {
                return redirect()->route('login')
                    ->with('error', 'Gagal mendapatkan token dari SSO BPS.');
            }

            $accessToken = $tokenResponse->json('access_token');

            // Get user info
            $userInfo = Http::withToken($accessToken)
                ->withoutVerifying()
                ->get('https://sso.bps.go.id/auth/realms/pegawai-bps/protocol/openid-connect/userinfo');

            if (!$userInfo->successful()) {
                return redirect()->route('login')
                    ->with('error', 'Gagal mendapatkan data pengguna dari SSO BPS.');
            }

            $bpsUser = $userInfo->json();

            $user = User::updateOrCreate(
                [
                    'provider'    => 'bps_sso',
                    'provider_id' => $bpsUser['sub'] ?? $bpsUser['preferred_username'] ?? '',
                ],
                [
                    'name'              => $bpsUser['name'] ?? $bpsUser['preferred_username'] ?? 'Pegawai BPS',
                    'email'             => $bpsUser['email'] ?? ($bpsUser['preferred_username'] . '@bps.go.id'),
                    'email_verified_at' => now(),
                ]
            );

            Auth::login($user, true);
            return redirect()->route('industry.index');

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal koneksi SSO BPS: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────
    //  LOGOUT
    // ─────────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
