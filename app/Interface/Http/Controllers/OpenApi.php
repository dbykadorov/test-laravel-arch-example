<?php

namespace App\Interface\Http\Controllers;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="Hexagonal Taskboard API",
 *     version="1.0.0",
 *     description="Demo REST API showcasing DDD + Hexagonal architecture."
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Local environment"
 * )
 *
 * @OA\Tag(
 *     name="Projects",
 *     description="Project aggregate endpoints"
 * )
 *
 * @OA\Tag(
 *     name="Tasks",
 *     description="Task aggregate endpoints"
 * )
 *
 * @OA\Schema(
 *     schema="TaskResource",
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="project_id", type="string", format="uuid"),
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="description", type="string", nullable=true),
 *    @OA\Property(property="status", type="string", enum={"todo","in_progress","done"}),
 *    @OA\Property(property="due_date", type="string", format="date", nullable=true),
 *    @OA\Property(property="created_at", type="string", format="date-time"),
 *    @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="ProjectResource",
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="name", type="string"),
 *    @OA\Property(property="status", type="string", enum={"active","archived"}),
 *    @OA\Property(property="created_at", type="string", format="date-time"),
 *    @OA\Property(property="updated_at", type="string", format="date-time"),
 *    @OA\Property(
 *        property="tasks",
 *        type="array",
 *        @OA\Items(ref="#/components/schemas/TaskResource")
 *    )
 * )
 *
 * @OA\Schema(
 *     schema="CreateProjectRequest",
 *     required={"name"},
 *    @OA\Property(property="name", type="string", maxLength=120)
 * )
 *
 * @OA\Schema(
 *     schema="CreateTaskRequest",
 *     required={"title"},
 *    @OA\Property(property="title", type="string", maxLength=255),
 *    @OA\Property(property="description", type="string", nullable=true),
 *    @OA\Property(property="due_date", type="string", format="date", nullable=true)
 * )
 *
 * @OA\Schema(
 *     schema="UpdateTaskRequest",
 *    @OA\Property(property="title", type="string", maxLength=255),
 *    @OA\Property(property="description", type="string", nullable=true),
 *    @OA\Property(property="due_date", type="string", format="date", nullable=true),
 *    @OA\Property(property="status", type="string", enum={"todo","in_progress","done"})
 * )
 *
 * @OA\Schema(
 *     schema="DomainError",
 *    @OA\Property(property="error", type="object",
 *        @OA\Property(property="message", type="string")
 *    )
 * )
 */
final class OpenApi
{
}
