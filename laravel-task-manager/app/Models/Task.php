<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    public const PENDING = 'pending';
    public const COMPLETED = 'completed';
    public const STATUSES = [self::PENDING, self::COMPLETED];

    protected $fillable = ['title', 'description', 'status'];

    public function isCompleted(): bool
    {
        return $this->status === self::COMPLETED;
    }
}
