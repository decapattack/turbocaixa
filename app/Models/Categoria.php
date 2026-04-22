<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $guarded = [];

    public function pai(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'pai_id');
    }

    public function filhos(): HasMany
    {
        return $this->hasMany(Categoria::class, 'pai_id');
    }

    public function produtos(): HasMany
    {
        return $this->hasMany(Produto::class);
    }
}
