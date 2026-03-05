<?php

namespace App\Models;

use App\Enums\TaskStatusEnum;
use App\Models\Traits\TaskRelations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes, TaskRelations;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
    ];

    protected $attributes = [
        'status' => 1,
    ];

    protected function casts(): array
    {
        return [
            'status'     => TaskStatusEnum::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeWithStatus($query, TaskStatusEnum $status)
    {
        return $query->where('status', $status->value);
    }
}
