<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class categories extends Model
{
    public function student(): HasMany
    {
        return $this->hasMany(products::class);
    }

    protected $fillable = [
        'name',
    ];
}