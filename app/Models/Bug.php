<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Severity;
use App\Enums\Status;

class Bug extends Model
{
    use HasFactory;

    protected $casts = [
        'status' => Status::class,
        'severity' => Severity::class,
    ];

    protected $fillable = [
        'title',
        'label',
        'description',
        'severity',
        'status',
        'story_id',
        'user_id',
    ];

}
