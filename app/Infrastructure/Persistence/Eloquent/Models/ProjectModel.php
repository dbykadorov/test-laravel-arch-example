<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProjectModel extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'projects';

    protected $fillable = [
        'id',
        'name',
        'status',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    public function tasks(): HasMany
    {
        return $this->hasMany(TaskModel::class, 'project_id');
    }
}
