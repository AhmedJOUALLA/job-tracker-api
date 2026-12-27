<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_list_applications(): void
    {
        $response = $this->getJson("/api/applications");

        $response->assertStatus(401);
    }
    public function test_user_can_create_an_application(): void
    {
        //Arrange
        $user = User::factory()->create();
        //Act
        $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/applications', [
            'company' => 'Capgemini',
            'position' => 'Stagiaire developpeur web',
            'status' => 'applied',
            'applied_at' => '2026-01-20',
        ]);
        //Assert
        $response->assertStatus(201)->assertJsonPath('data.company', 'Capgemini');
        $this->assertDatabaseHas('applications', [
            'company' => 'Capgemini',
            'user_id' => $user->id,
        ]);
    }
}
