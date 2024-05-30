<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Priority;
use App\Enums\Status;

class Story extends Model
{
    use HasFactory;

    protected $casts = [
        'status' => Status::class,
        'priority' => Priority::class,
    ];

    protected $fillable = [
        'title',
        'label',
        'priority',
        'status',
        'assignee',
        'points',
        'description',
    ];

}
