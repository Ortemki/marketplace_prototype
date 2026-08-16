<?php
declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Enums\Users\UserStatus;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class AccountSuspendedPageTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_suspended_user_is_redirected_to_account_suspended_page(): void
    {
        $buyer = $this->createBuyer(['status' => UserStatus::Suspended]);

        $response = $this->actingAs($buyer)->get('/buyer');

        $response
            ->assertStatus(Response::HTTP_FOUND)
            ->assertRedirect(route('account.suspended'));

        $this->assertGuest();
    }

    public function test_account_suspended_page_is_accessible(): void
    {
        $this->get('/account-suspended')
            ->assertStatus(Response::HTTP_OK)
            ->assertSee(__('ui/auth.suspended.title'), false);
    }
}
