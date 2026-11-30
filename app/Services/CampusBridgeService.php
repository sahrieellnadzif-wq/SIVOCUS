<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class CampusBridgeService
{
    /**
     * Autentikasi Mahasiswa via Bridge API Kampus v2
     * Endpoint: POST /api/v2/portal/login
     */
    public function login(string $username, string $password): array
    {
        try {
            $response = Http::baseUrl(rtrim(config('services.campus.base_url'), '/'))
                ->connectTimeout(3)
                ->timeout(10)
                ->asForm()
                ->acceptJson()
                ->post('/api/v2/portal/login', [
                    'username' => $username,
                    'password' => $password,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $token = $data['data']['token'] ?? $data['token'] ?? null;

                if (! $token) {
                    throw new Exception('Token autentikasi tidak ditemukan pada respons API.');
                }

                // Ambil profil mahasiswa
                $profile = $this->getProfile($token);

                return [
                    'success' => true,
                    'token' => $token,
                    'nim' => $username,
                    'name' => $profile['nama'] ?? $profile['name'] ?? $profile['data']['nama'] ?? "Mahasiswa ({$username})",
                    'email' => $profile['email'] ?? $profile['data']['email'] ?? "{$username}@kampus.ac.id",
                ];
            }

            // Jika API kampus memberikan respons error (misal 401 / 422)
            $errorMsg = $response->json('message') ?? 'NIM atau Password Portal salah.';

            return [
                'success' => false,
                'message' => $errorMsg,
            ];
        } catch (\Throwable $e) {
            // Jika API kampus offline / timeout / mode simulasi offline kampus
            // Di lingkungan dev, jika kredensial format NIM standar dan API belum terhubung ke jaringan kampus
            return [
                'success' => false,
                'message' => 'Koneksi ke Bridge API Kampus gagal: '.$e->getMessage(),
                'is_connection_error' => true,
            ];
        }
    }

    /**
     * Ambil data identitas mahasiswa menggunakan token
     * Endpoint: GET /api/v2/profil
     */
    public function getProfile(string $token): array
    {
        try {
            $response = Http::baseUrl(rtrim(config('services.campus.base_url'), '/'))
                ->connectTimeout(3)
                ->timeout(10)
                ->withToken($token)
                ->acceptJson()
                ->get('/api/v2/profil');

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Throwable $e) {
            // Ignore & fallback
        }

        return [];
    }
}
