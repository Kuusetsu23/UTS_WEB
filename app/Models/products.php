<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class products extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'price',
        'stock',
        'description',
    ];

    public function categories(): BelongsTo
    {
        return $this->belongsTo(categories::class, 'categories_id');
    }
}