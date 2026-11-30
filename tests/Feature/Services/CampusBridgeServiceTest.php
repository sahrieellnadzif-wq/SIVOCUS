<?php

namespace Tests\Feature\Services;

use App\Services\CampusBridgeService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CampusBridgeServiceTest extends TestCase
{
    public function test_login_authenticates_with_bridge_and_fetches_the_student_profile(): void
    {
        config()->set('services.campus.base_url', 'https://bridge.ecampuz.com/');
        Http::preventStrayRequests();
        Http::fake([
            'bridge.ecampuz.com/api/v2/portal/login' => Http::response([
                'data' => ['token' => 'bridge-token'],
            ]),
            'bridge.ecampuz.com/api/v2/profil' => Http::response([
                'data' => [
                    'nama' => 'Mahasiswa Uji',
                    'email' => 'mahasiswa@example.test',
                ],
            ]),
        ]);

        $result = (new CampusBridgeService)->login('2388010008', 'portal-password');

        $this->assertSame([
            'success' => true,
            'token' => 'bridge-token',
            'nim' => '2388010008',
            'name' => 'Mahasiswa Uji',
            'email' => 'mahasiswa@example.test',
        ], $result);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://bridge.ecampuz.com/api/v2/portal/login'
            && $request->hasHeader('Content-Type', 'application/x-www-form-urlencoded')
            && $request['username'] === '2388010008'
            && $request['password'] === 'portal-password');
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://bridge.ecampuz.com/api/v2/profil'
            && $request->hasHeader('Authorization', 'Bearer bridge-token'));
        Http::assertSentCount(2);
    }

    public function test_invalid_bridge_credentials_return_the_api_message_without_fetching_profile(): void
    {
        config()->set('services.campus.base_url', 'https://bridge.ecampuz.com');
        Http::preventStrayRequests();
        Http::fake([
            'bridge.ecampuz.com/api/v2/portal/login' => Http::response([
                'message' => 'Kredensial tidak valid.',
            ], 401),
        ]);

        $result = (new CampusBridgeService)->login('2388010008', 'wrong-password');

        $this->assertSame([
            'success' => false,
            'message' => 'Kredensial tidak valid.',
        ], $result);
        Http::assertSentCount(1);
    }
}
