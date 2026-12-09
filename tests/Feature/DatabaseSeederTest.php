<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_seed_creates_only_master_data_and_one_admin(): void
    {
        $this->seed();

        $this->assertSame(3, Role::count());
        $this->assertSame(1, User::count());
        $this->assertSame(0, ApprovalRequest::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@siap.id']);
        $this->assertDatabaseHas('roles', ['slug' => 'admin']);
        $this->assertDatabaseHas('qr_templates', ['name' => 'default']);
        $this->assertDatabaseHas('printer_profiles', ['name' => 'default']);
    }

    public function test_demo_seed_only_runs_when_enabled(): void
    {
        Storage::fake('local');

        putenv('SEED_DEMO_DATA=true');
        $_ENV['SEED_DEMO_DATA'] = 'true';
        $_SERVER['SEED_DEMO_DATA'] = 'true';

        try {
            $this->seed();
        } finally {
            putenv('SEED_DEMO_DATA');
            unset($_ENV['SEED_DEMO_DATA'], $_SERVER['SEED_DEMO_DATA']);
        }

        $this->assertGreaterThan(1, User::count());
        $this->assertGreaterThan(0, ApprovalRequest::count());
    }
}
