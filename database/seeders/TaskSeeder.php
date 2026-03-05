<?php

namespace Database\Seeders;

use App\Enums\TaskStatusEnum;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function (User $user) {
            Task::factory(5)->pending()->create(['user_id' => $user->id]);
            Task::factory(3)->inProgress()->create(['user_id' => $user->id]);
            Task::factory(2)->completed()->create(['user_id' => $user->id]);
        });
    }
}
