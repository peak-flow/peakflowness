<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InboxItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'ai_suggestion' => 'array',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isProcessed(): bool
    {
        return $this->status === 'processed';
    }

    public function markProcessed(): void
    {
        $this->update(['status' => 'processed']);
    }

    public function archive(): void
    {
        $this->update(['status' => 'archived']);
    }
}
