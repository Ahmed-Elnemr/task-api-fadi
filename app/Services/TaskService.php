<?php

namespace App\Services;

use App\Enums\TaskStatusEnum;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository
    ) {}

    public function listForUser(int $userId, int $limit, ?string $status): LengthAwarePaginator
    {
        return $this->taskRepository->paginateForUser($userId, min($limit, 100), $status);
    }

    public function create(int $userId, array $data): Task
    {
        //TODO: convert label string → int before persisting (enum is int-backed)
        $statusValue = isset($data['status'])
            ? TaskStatusEnum::fromLabel($data['status'])->value
            : TaskStatusEnum::Pending->value;

        return $this->taskRepository->create([
            'user_id'     => $userId,
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => $statusValue,
        ]);
    }

    public function update(Task $task, array $data): Task
    {
        $payload = array_filter([
            'title'       => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
        ], fn($v) => $v !== null);

        if (array_key_exists('description', $data)) {
            $payload['description'] = $data['description'];
        }

        if (isset($data['status'])) {
            $payload['status'] = TaskStatusEnum::fromLabel($data['status'])->value;
        }

        return $this->taskRepository->update($task, $payload);
    }

    public function delete(Task $task): void
    {
        $this->taskRepository->delete($task);
    }
}
