<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BridgeSSOService
{
    protected bool $enabled;
    protected string $baseUrl;
    protected int $timeout;
    protected bool $simulate;

    public function __construct()
    {
        $this->enabled = (bool) config('services.bridge_sso.enabled', true);
        $this->baseUrl = (string) config('services.bridge_sso.base_url', 'https://bridge.uinssc.ac.id');
        $this->timeout = (int) config('services.bridge_sso.timeout', 8);
        $this->simulate = (bool) config('services.bridge_sso.simulate', false);
    }

    /**
     * Autentikasi User via Bridge API eCampuz / Portal Akademik
     * Endpoint: POST {BASE_URL}/api/v2/portal/login
     */
    public function login(string $username, string $password): array
    {
        if ($this->simulate) {
            return $this->simulateLogin($username, $password);
        }

        try {
            $response = Http::baseUrl($this->baseUrl)
                ->connectTimeout(min(8, $this->timeout))
                ->timeout($this->timeout)
                ->asForm()
                ->acceptJson()
                ->post('/api/v2/portal/login', [
                    'username' => $username,
                    'password' => $password,
                ]);

            if ($response->successful()) {
                $payload = $response->json();
                $data = is_array($payload['data'] ?? null) ? $payload['data'] : [];
                $token = $data['token'] ?? $payload['token'] ?? null;

                if (! $token) {
                    return [
                        'success' => false,
                        'message' => 'Token autentikasi tidak ditemukan pada respons API kampus.',
                    ];
                }

                return [
                    'success' => true,
                    'token' => $token,
                    'username' => $data['username'] ?? $username,
                    'name' => $data['nama'] ?? $data['name'] ?? null,
                ];
            }

            $errorMessage = $response->json('message') 
                ?? $response->json('error') 
                ?? 'NIM/NIP atau Password Portal salah.';

            return [
                'success' => false,
                'message' => $errorMessage,
            ];
        } catch (ConnectionException $e) {
            Log::warning("BridgeSSOService: Koneksi ke server kampus gagal ({$this->baseUrl}): " . $e->getMessage());

            // Jika dev mode atau simulasi fallback
            if (config('app.debug')) {
                return $this->simulateLogin($username, $password);
            }

            return [
                'success' => false,
                'message' => 'Gagal terhubung ke server SSO Kampus (Waktu habis / Server tidak merespon).',
                'is_connection_error' => true,
            ];
        } catch (\Throwable $e) {
            Log::error('BridgeSSOService: Terjadi kesalahan tidak terduga: ' . $e->getMessage());

            if (config('app.debug')) {
                return $this->simulateLogin($username, $password);
            }

            return [
                'success' => false,
                'message' => 'Terjadi gangguan pada layanan SSO Portal Kampus: ' . $e->getMessage(),
                'is_connection_error' => true,
            ];
        }
    }

    /**
     * Ambil data profil pengguna dari API Kampus
     * Endpoint: GET {BASE_URL}/api/v2/portal/profile atau {BASE_URL}/api/v2/profil
     */
    public function getProfile(string $token, string $username): array
    {
        if ($this->simulate) {
            return $this->simulateProfile($username);
        }

        try {
            // Gunakan endpoint utama /api/v2/profil terlebih dahulu
            $response = Http::baseUrl($this->baseUrl)
                ->connectTimeout(min(8, $this->timeout))
                ->timeout($this->timeout)
                ->withToken($token)
                ->acceptJson()
                ->get('/api/v2/profil');

            // Fallback ke /api/v2/portal/profile jika 404
            if ($response->status() === 404) {
                $response = Http::baseUrl($this->baseUrl)
                    ->connectTimeout(min(8, $this->timeout))
                    ->timeout($this->timeout)
                    ->withToken($token)
                    ->acceptJson()
                    ->get('/api/v2/portal/profile');
            }

            if ($response->successful()) {
                $raw = $response->json();
                $data = is_array($raw['data'] ?? null) ? $raw['data'] : (is_array($raw) ? $raw : []);

                return [
                    'name' => $data['nama'] ?? $data['name'] ?? $raw['nama'] ?? $raw['name'] ?? null,
                    'unit_or_prodi' => $data['unit_or_prodi'] ?? $data['prodi'] ?? $data['unit'] ?? $data['jurusan'] ?? null,
                    'email' => $data['email'] ?? $raw['email'] ?? null,
                    'phone' => $data['phone'] ?? $data['no_hp'] ?? $data['telepon'] ?? null,
                    'role' => (isset($data['nip']) || (strlen($username) >= 15 && is_numeric($username))) ? 'dosen' : 'mahasiswa',
                ];
            }
        } catch (\Throwable $e) {
            Log::warning("BridgeSSOService: Gagal mengambil profil untuk {$username}: " . $e->getMessage());
        }

        return [
            'name' => null,
            'unit_or_prodi' => null,
            'email' => null,
            'phone' => null,
            'role' => null,
        ];
    }

    /**
     * Simulasi login untuk fallback mode development / offline
     */
    public function simulateLogin(string $username, string $password): array
    {
        return [
            'success' => true,
            'token' => 'simulated-token-' . base64_encode($username),
            'username' => $username,
            'is_simulated' => true,
        ];
    }

    /**
     * Simulasi data profil untuk fallback mode development / offline
     */
    public function simulateProfile(string $username): array
    {
        $isNumeric = is_numeric($username);
        $isDosen = $isNumeric && strlen($username) >= 15;

        return [
            'name' => ($isDosen ? 'Dosen ' : 'Mahasiswa ') . $username,
            'unit_or_prodi' => $isDosen ? 'Fakultas Sains dan Teknologi' : 'Teknik Informatika',
            'email' => "{$username}@uinssc.ac.id",
            'phone' => null,
            'role' => $isDosen ? 'dosen' : 'mahasiswa',
        ];
    }
}
