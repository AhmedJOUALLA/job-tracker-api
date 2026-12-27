<?php

namespace Tests\Feature;

use App\Models\Application;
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
        $response = $this->actingAs($user, "sanctum")->postJson(
            "/api/applications",
            [
                "company" => "Capgemini",
                "position" => "Stagiaire developpeur web",
                "status" => "applied",
                "applied_at" => "2026-01-20",
            ],
        );
        //Assert
        $response
            ->assertStatus(201)
            ->assertJsonPath("data.company", "Capgemini");
        $this->assertDatabaseHas("applications", [
            "company" => "Capgemini",
            "user_id" => $user->id,
        ]);
    }

    public function test_user_cannot_view_another_users_applications(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $application = Application::factory()->for($owner)->create();

        $response = $this->actingAs($intruder, "sanctum")->getJson(
            "/api/applications/{$application->id}",
        );

        $response->assertStatus(403);
    }

    public function test_user_only_sees_own_applications(): void
    {
        $A = User::factory()->create();
        $B = User::factory()->create();
        $appsA = Application::factory()->count(3)->for($A)->create();
        $appsB = Application::factory()->count(2)->for($B)->create();

        $response = $this->actingAs($A, "sanctum")->getJson(
            "/api/applications",
        );

        $response->assertStatus(200)->assertJsonCount(3, "data");
    }

    public function test_user_can_filter_applications_by_status(): void
    {
        $user = User::factory()->create();

        Application::factory()
            ->count(3)
            ->for($user)
            ->create(["status" => "interview"]);
        Application::factory()
            ->count(2)
            ->for($user)
            ->create(["status" => "applied"]);

        $response = $this->actingAs($user, "sanctum")->getJson(
            "/api/applications?status=interview",
        );

        $response->assertStatus(200)->assertJsonCount(3, "data");
    }

    public function test_user_can_update_own_application(): void
    {
        $user = User::factory()->create();
        $application = Application::factory()
            ->for($user)
            ->create([
                "status" => "applied",
            ]);

        $response = $this->actingAs($user, "sanctum")->putJson(
            "/api/applications/{$application->id}",
            ["status" => "offer"],
        );

        $response->assertStatus(200);
        $this->assertDatabaseHas("applications", [
            "id" => $application->id,
            "user_id" => $user->id,
            "status" => "offer",
        ]);
    }

    public function test_user_can_delete_own_application(): void
    {
        $user = User::factory()->create();
        $application = Application::factory()->for($user)->create();

        $response = $this->actingAs($user, "sanctum")->deleteJson(
            "/api/applications/{$application->id}",
        );

        $response->assertStatus(204);
        $this->assertDatabaseMissing("applications", [
            "id" => $application->id,
        ]);
    }

    public function test_validation_rejects_invalid_status(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, "sanctum")->postJson(
            "/api/applications",
            [
                "status" => "pending",
            ],
        );

        $response->assertStatus(422)->assertJsonValidationErrors("status");
    }
}
