<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromptTemplate extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'prompt_text',
    ];

    /**
     * Get the category that owns this prompt template.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
