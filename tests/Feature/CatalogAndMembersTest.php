<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAndMembersTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_books_and_members_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $responseBooks = $this->actingAs($admin)->get('/books');
        $responseBooks->assertStatus(200);

        $responseMembers = $this->actingAs($admin)->get('/members');
        $responseMembers->assertStatus(200);
    }
}
