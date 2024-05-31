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
        'priority' => Priority::class,
        'status' => Status::class,
    ];

    protected $fillable = [
        'title',
        'label',
        'description',
        'priority',
        'status',
        'points',
        'user_id',
    ];

}
