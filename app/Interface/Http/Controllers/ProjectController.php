<?php

namespace App\Interface\Http\Controllers;

use App\Application\Projects\CreateProjectData;
use App\Application\Projects\CreateProjectService;
use App\Application\Projects\DeleteProjectService;
use App\Application\Projects\ListProjectsService;
use App\Application\Projects\ShowProjectService;
use App\Interface\Http\Requests\CreateProjectRequest;
use App\Interface\Http\Resources\ApiResponse;
use Illuminate\Routing\Controller;
use OpenApi\Annotations as OA;

class ProjectController extends Controller
{
    public function __construct(
        private readonly CreateProjectService $createProject,
        private readonly ListProjectsService $listProjects,
        private readonly ShowProjectService $showProject,
        private readonly DeleteProjectService $deleteProject,
    ) {
    }

    /**
     * @OA\Get(
     *     path="/api/projects",
     *     tags={"Projects"},
     *     summary="List projects with their tasks",
     *     @OA\Response(
     *         response=200,
     *         description="Projects fetched",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/ProjectResource")
     *             )
     *         )
     *     )
     * )
     */
    public function index()
    {
        $projects = array_map(fn ($project) => $project->toArray(), $this->listProjects->handle());

        return ApiResponse::success($projects);
    }

    /**
     * @OA\Post(
     *     path="/api/projects",
     *     tags={"Projects"},
     *     summary="Create a new project",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/CreateProjectRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Project created",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", ref="#/components/schemas/ProjectResource")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Domain validation error",
     *         @OA\JsonContent(ref="#/components/schemas/DomainError")
     *     )
     * )
     */
    public function store(CreateProjectRequest $request)
    {
        $result = $this->createProject->handle(new CreateProjectData($request->string('name')));

        return ApiResponse::success($result->toArray(), 201);
    }

    /**
     * @OA\Get(
     *     path="/api/projects/{project}",
     *     tags={"Projects"},
     *     summary="Show a single project",
     *     @OA\Parameter(
     *         name="project",
     *         in="path",
     *         required=true,
     *         description="Project UUID",
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Project fetched",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", ref="#/components/schemas/ProjectResource")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Domain validation error",
     *         @OA\JsonContent(ref="#/components/schemas/DomainError")
     *     )
     * )
     */
    public function show(string $project)
    {
        $result = $this->showProject->handle($project);

        return ApiResponse::success($result->toArray());
    }

    /**
     * @OA\Delete(
     *     path="/api/projects/{project}",
     *     tags={"Projects"},
     *     summary="Delete a project if it has no open tasks",
     *     @OA\Parameter(
     *         name="project",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\Response(
     *         response=202,
     *         description="Project deletion queued",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="message", type="string")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Domain validation error",
     *         @OA\JsonContent(ref="#/components/schemas/DomainError")
     *     )
     * )
     */
    public function destroy(string $project)
    {
        $this->deleteProject->handle($project);

        return ApiResponse::message('Project deleted.', 202);
    }
}
