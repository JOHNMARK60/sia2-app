<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserMigrationSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_model_accepts_and_casts_custom_fields(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['role', 'is_active']));

        $user = User::create([
            'name' => 'Admin Student',
            'email' => 'admin.student@example.com',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => false,
        ]);

        $this->assertSame('admin', $user->role);
        $this->assertFalse($user->is_active);
        $this->assertIsBool($user->is_active);
    }
}
