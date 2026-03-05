<?php

namespace App\Repositories;

use App\Enums\TaskStatusEnum;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskRepository implements TaskRepositoryInterface
{
    public function paginateForUser(int $userId, int $limit, ?string $status): LengthAwarePaginator
    {
        $query = Task::with('user')->forUser($userId)->latest();

        if ($status !== null) {
            $query->withStatus(TaskStatusEnum::fromLabel($status));
        }

        return $query->paginate($limit);
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh();
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}
