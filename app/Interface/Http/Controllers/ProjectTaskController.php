<?php

namespace App\Interface\Http\Controllers;

use App\Application\Tasks\CreateTaskData;
use App\Application\Tasks\CreateTaskService;
use App\Application\Tasks\ListProjectTasksService;
use App\Interface\Http\Requests\CreateTaskRequest;
use App\Interface\Http\Resources\ApiResponse;
use Illuminate\Routing\Controller;
use OpenApi\Annotations as OA;

class ProjectTaskController extends Controller
{
    public function __construct(
        private readonly CreateTaskService $createTask,
        private readonly ListProjectTasksService $listTasks,
    ) {
    }

    /**
     * @OA\Get(
     *     path="/api/projects/{project}/tasks",
     *     tags={"Tasks"},
     *     summary="List tasks that belong to a project",
     *     @OA\Parameter(
     *         name="project",
     *         in="path",
     *         required=true,
     *         description="Project UUID",
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Tasks fetched",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/TaskResource")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Domain error",
     *         @OA\JsonContent(ref="#/components/schemas/DomainError")
     *     )
     * )
     */
    public function index(string $project)
    {
        $tasks = array_map(
            fn ($task) => $task->toArray(),
            $this->listTasks->handle($project)
        );

        return ApiResponse::success($tasks);
    }

    /**
     * @OA\Post(
     *     path="/api/projects/{project}/tasks",
     *     tags={"Tasks"},
     *     summary="Create a task inside a project",
     *     @OA\Parameter(
     *         name="project",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/CreateTaskRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Task created",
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
    public function store(string $project, CreateTaskRequest $request)
    {
        $task = $this->createTask->handle(
            new CreateTaskData(
                $project,
                $request->string('title'),
                $request->input('description'),
                $request->input('due_date'),
            )
        );

        return ApiResponse::success($task->toArray(), 201);
    }
}
