<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BridgeSSOService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(protected BridgeSSOService $ssoService) {}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('mahasiswa.dashboard');
        }

        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ], [
            'identifier.required' => 'Akun Portal Kampus wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim($credentials['identifier']);
        $password = $credentials['password'];

        $apiResult = $this->ssoService->login($identifier, $password);

        if ($apiResult['success']) {
            $profile = $this->ssoService->getProfile($apiResult['token'], $identifier);

            $existingUser = User::where('nim', $identifier)->first();
            $resolvedName = $profile['name']
                ?? $apiResult['name']
                ?? $existingUser?->name
                ?? "Pengguna {$identifier}";
            $resolvedEmail = $profile['email']
                ?? $existingUser?->email
                ?? "{$identifier}@uinssc.ac.id";

            $user = User::updateOrCreate(
                ['nim' => $identifier],
                [
                    'name' => $resolvedName,
                    'email' => $resolvedEmail,
                    'prodi' => $profile['unit_or_prodi'] ?? $existingUser?->prodi,
                    'phone' => $existingUser?->phone ?: ($profile['phone'] ?? null),
                ]
            );

            session(['bridge_sso_token' => $apiResult['token']]);

            Auth::login($user);
            $request->session()->regenerate();

            $welcomeMsg = ! empty($apiResult['is_simulated'])
                ? "Selamat datang, {$user->name}! (Mode dev/simulasi)"
                : "Selamat datang, {$user->name}!";

            return $this->redirectByRole($user, $welcomeMsg);
        }

        return back()
            ->withErrors(['identifier' => $apiResult['message'] ?? 'NIM/NIP atau Password Portal salah.'])
            ->onlyInput('identifier');
    }

    private function redirectByRole(User $user, string $message): RedirectResponse
    {
        return redirect()
            ->route($user->isAdmin() ? 'admin.dashboard' : 'mahasiswa.dashboard')
            ->with('success', $message);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('logged_out_to_landing', true);

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}
