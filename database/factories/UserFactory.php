<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $first_name = fake()->firstName();
        $last_name = fake()->lastName();

        $name = "{$first_name} {$last_name}";
        $id = strtolower("{$first_name}.{$last_name}");

        return [
            'name' => $name,
            'uniqueid' => $uniqueid = $id.'@'.fake()->safeEmailDomain(),
            'email' => $uniqueid,
            'emails' => random_int(0, 1) ? "$uniqueid;".fake()->safeEmail() : null,
        ];
    }
}
