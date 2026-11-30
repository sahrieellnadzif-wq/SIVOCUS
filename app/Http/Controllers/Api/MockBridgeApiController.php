<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MockBridgeApiController extends Controller
{
    /**
     * Database dummy mahasiswa yang cocok dengan NIM dan Password
     */
    protected array $students = [
        '210101001' => [
            'password' => 'password123',
            'nama' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@uinssc.ac.id',
            'prodi' => 'Teknik Informatika',
            'fakultas' => 'Sains dan Teknologi',
            'semester' => '6',
        ],
        '210101002' => [
            'password' => 'password123',
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@uinssc.ac.id',
            'prodi' => 'Sistem Informasi',
            'fakultas' => 'Sains dan Teknologi',
            'semester' => '6',
        ],
        '220101003' => [
            'password' => 'password123',
            'nama' => 'Budi Santoso',
            'email' => 'budi.santoso@uinssc.ac.id',
            'prodi' => 'Teknik Informatika',
            'fakultas' => 'Sains dan Teknologi',
            'semester' => '4',
        ],
    ];

    /**
     * POST /api/v2/portal/login
     */
    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if (! $username || ! $password) {
            return response()->json([
                'status' => 'error',
                'message' => 'Username dan password wajib diisi.',
            ], 422);
        }

        // Cek apakah mahasiswa terdaftar di daftar dummy
        if (isset($this->students[$username])) {
            if ($this->students[$username]['password'] !== $password) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Password portal salah.',
                ], 401);
            }
            $student = $this->students[$username];
        } else {
            // Jika NIM lain, password default adalah password123 atau sama dengan NIM
            if ($password !== 'password123' && $password !== $username) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'NIM atau Password portal salah. (Gunakan password: password123)',
                ], 401);
            }

            $student = [
                'nama' => 'Mahasiswa ' . $username,
                'email' => $username . '@uinssc.ac.id',
                'prodi' => 'Informatika',
                'fakultas' => 'Sains dan Teknologi',
                'semester' => '4',
            ];
        }

        // Generate token base64 yang menyimpan username
        $token = base64_encode(json_encode([
            'nim' => $username,
            'random' => Str::random(16),
            'time' => time(),
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Login portal kampus berhasil.',
            'data' => [
                'token' => $token,
                'nim' => $username,
                'nama' => $student['nama'],
            ],
            'token' => $token,
        ]);
    }

    /**
     * GET /api/v2/profil
     */
    public function profile(Request $request)
    {
        $authHeader = $request->header('Authorization', '');
        $token = Str::after($authHeader, 'Bearer ');

        $nim = null;
        if ($token) {
            $decoded = json_decode(base64_decode($token), true);
            $nim = $decoded['nim'] ?? null;
        }

        if (! $nim) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated / Token tidak valid.',
            ], 401);
        }

        $student = $this->students[$nim] ?? [
            'nama' => 'Mahasiswa ' . $nim,
            'email' => $nim . '@uinssc.ac.id',
            'prodi' => 'Informatika',
            'fakultas' => 'Sains dan Teknologi',
            'semester' => '4',
        ];

        return response()->json([
            'status' => 'success',
            'data' => [
                'nim' => $nim,
                'nama' => $student['nama'],
                'name' => $student['nama'],
                'email' => $student['email'],
                'prodi' => $student['prodi'],
                'fakultas' => $student['fakultas'],
                'semester' => $student['semester'],
            ],
            'nama' => $student['nama'],
            'email' => $student['email'],
        ]);
    }
}
