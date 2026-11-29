<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_seeder_creates_kasir_account_idempotently(): void
    {
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class);

        $kasir = User::query()->where('email', 'kasir@gmail.com')->firstOrFail();

        $this->assertSame('kasir', $kasir->role);
        $this->assertTrue(Hash::check('123456', $kasir->password));
        $this->assertDatabaseCount('users', 6);
    }
}
