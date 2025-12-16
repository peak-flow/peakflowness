<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiCompletion extends Model
{
    protected $guarded = [];

    protected $casts = [
        'success' => 'boolean',
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'duration_ms' => 'integer',
    ];
}
