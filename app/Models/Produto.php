<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class Produto extends Model implements Auditable
{
    use AuditableTrait;

    protected $guarded = [];

    protected $casts = [
        'preco_custo' => 'decimal:2',
        'preco_venda' => 'decimal:2',
        'estoque_atual' => 'decimal:4',
        'estoque_minimo' => 'decimal:4',
        'ativo' => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(MovimentacaoEstoque::class);
    }

    /**
     * Check if stock is low
     */
    public function estoqueBaixo(): bool
    {
        return $this->estoque_atual <= $this->estoque_minimo;
    }

    /**
     * Get image URL
     */
    public function getImagemUrlAttribute(): string
    {
        if ($this->imagem) {
            return asset('storage/' . $this->imagem);
        }
        return asset('images/no-image.png');
    }
}
