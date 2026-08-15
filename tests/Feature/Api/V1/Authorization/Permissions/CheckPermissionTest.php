<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Authorization\Permissions;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class CheckPermissionTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    private const ENDPOINT = '/api/v1/testing/permission';
    private const PERMISSION = 'users.moderate';

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware([
            'api',
            'auth',
            'permission:'.self::PERMISSION,
        ])->get(
            self::ENDPOINT,
            static fn (): JsonResponse => response()->json(),
        );
    }

    public function test_guest_cannot_access_a_protected_endpoint(): void
    {
        $this->getJson(self::ENDPOINT)
            ->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    }

    public function test_user_without_permission_cannot_access_a_protected_endpoint(): void
    {
        $user = $this->createBuyer();

        $this->actingAs($user)
            ->getJson(self::ENDPOINT)
            ->assertStatus(HttpResponse::HTTP_FORBIDDEN)
            ->assertExactJson([
                'message' => 'You do not have permission to perform this action.',
            ]);
    }

    public function test_user_with_permission_can_access_a_protected_endpoint(): void
    {
        $user = $this->createBuyer();
        $this->grantPermission($user, self::PERMISSION);

        $this->actingAs($user)
            ->getJson(self::ENDPOINT)
            ->assertStatus(HttpResponse::HTTP_OK);
    }
}
