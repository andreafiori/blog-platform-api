<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_factory_creates_a_user_with_expected_attributes(): void
    {
        $user = User::factory()->create();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $user->email,
        ]);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_user_factory_unverified_state_leaves_email_unverified(): void
    {
        $user = User::factory()->unverified()->create();

        $this->assertNull($user->email_verified_at);
    }

    public function test_user_password_is_hashed_when_saved(): void
    {
        $user = User::factory()->create([
            'password' => 'secret-123',
        ]);

        $this->assertTrue(Hash::check('secret-123', $user->fresh()->password));
    }

    public function test_user_hides_password_and_remember_token_when_serialized(): void
    {
        $user = User::factory()->create();

        $attributes = $user->toArray();

        $this->assertArrayNotHasKey('password', $attributes);
        $this->assertArrayNotHasKey('remember_token', $attributes);
    }
}
