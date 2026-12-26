<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id" => User::factory(),
            "company" => fake()->company(),
            "position" => fake()->randomElement([
                "Web Developer Intern",
                "Junior Laravel Developer",
                "Junior React Developer",
                "Full-Stack Intern",
                "PHP Developer",
            ]),
            "status" => fake()->randomElement([
                "applied",
                "interview",
                "offer",
                "rejected",
            ]),
            "applied_at" => fake()->dateTimeBetween("-2 months", "now"),
            "link" => fake()->optional(0.7)->url(),
            "notes" => fake()->optional(0.5)->sentence(),
        ];
    }
}
