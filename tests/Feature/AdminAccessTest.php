<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->regularUser = User::factory()->create(['is_admin' => false]);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin')
             ->assertStatus(200);
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->regularUser)
             ->get('/admin')
             ->assertStatus(403);
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_access_users_list(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/users')
             ->assertStatus(200);
    }

    public function test_admin_can_access_processing_history(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/processing-history')
             ->assertStatus(200);
    }

    public function test_admin_can_access_faqs_list(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/faqs')
             ->assertStatus(200);
    }

    public function test_admin_can_access_contacts_list(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/contacts')
             ->assertStatus(200);
    }

    public function test_admin_can_access_settings_page(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/settings')
             ->assertStatus(200);
    }

    public function test_regular_user_cannot_access_faqs_admin(): void
    {
        $this->actingAs($this->regularUser)
             ->get('/admin/faqs')
             ->assertStatus(403);
    }
}
