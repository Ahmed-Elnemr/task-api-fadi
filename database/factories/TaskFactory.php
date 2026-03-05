<?php

namespace Database\Factories;

use App\Enums\TaskStatusEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'     => User::factory(),
            'title'       => fake()->sentence(4),
            'description' => fake()->optional(0.8)->paragraph(),
            'status'      => fake()->randomElement(TaskStatusEnum::values()),
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => TaskStatusEnum::Pending->value]);
    }

    public function inProgress(): static
    {
        return $this->state(['status' => TaskStatusEnum::InProgress->value]);
    }

    public function completed(): static
    {
        return $this->state(['status' => TaskStatusEnum::Completed->value]);
    }
}
