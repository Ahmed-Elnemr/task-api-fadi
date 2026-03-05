<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\TaskStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly TaskService $taskService) {}



    public function statuses(): JsonResponse
    {
        $statuses = collect(TaskStatusEnum::cases())->map(fn($s) => [
            'value' => $s->label(),
            'label' => $s->displayName(),
        ]);

        return $this->success($statuses);
    }

    public function index(Request $request): JsonResponse
    {
        $tasks = $this->taskService
            ->listForUser($this->userId(), $request->integer('limit', 15), $request->query('status'));

        return $this->paginated(TaskResource::collection($tasks));
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $this->taskService->create($this->userId(), $request->validated());

        return $this->success(TaskResource::make($task), 'Task created', 201);
    }

    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        return $this->success(TaskResource::make($task->load('user')));
    }

    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $task = $this->taskService->update($task, $request->validated());

        return $this->success(TaskResource::make($task), 'Task updated');
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->delete($task);

        return $this->success(null, 'Task deleted');
    }
}
