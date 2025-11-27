<?php

namespace App\Interface\Http\Controllers;

use App\Application\Tasks\UpdateTaskData;
use App\Application\Tasks\UpdateTaskService;
use App\Interface\Http\Requests\UpdateTaskRequest;
use App\Interface\Http\Resources\ApiResponse;
use Illuminate\Routing\Controller;
use OpenApi\Annotations as OA;

class TaskController extends Controller
{
    public function __construct(private readonly UpdateTaskService $updateTask)
    {
    }

    /**
     * @OA\Patch(
     *     path="/api/tasks/{task}",
     *     tags={"Tasks"},
     *     summary="Update or complete a task",
     *     @OA\Parameter(
     *         name="task",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdateTaskRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Task updated",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", ref="#/components/schemas/TaskResource")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Domain error",
     *         @OA\JsonContent(ref="#/components/schemas/DomainError")
     *     )
     * )
     */
    public function update(string $task, UpdateTaskRequest $request)
    {
        $result = $this->updateTask->handle(
            new UpdateTaskData(
                $task,
                $request->input('title'),
                $request->input('description'),
                $request->input('due_date'),
                $request->input('status'),
            )
        );

        return ApiResponse::success($result->toArray());
    }
}
