<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get prompt templates in this category.
     */
    public function promptTemplates(): HasMany
    {
        return $this->hasMany(PromptTemplate::class);
    }

    /**
     * Get chat sessions grouped under this category.
     */
    public function chatSessions(): HasMany
    {
        return $this->hasMany(ChatSession::class);
    }
}
