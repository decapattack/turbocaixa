<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class Pedido extends Model implements Auditable
{
    use SoftDeletes, AuditableTrait;

    protected $guarded = [];

    protected $casts = [
        'valor_total' => 'decimal:2',
        'data_emissao' => 'datetime',
        'data_entrega' => 'datetime',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(ItemPedido::class);
    }

    public function canEdit(): bool
    {
        return in_array($this->status, ['orcamento', 'pendente']);
    }

    public function isFaturado(): bool
    {
        return $this->status === 'faturado';
    }

    public function isCancelado(): bool
    {
        return $this->status === 'cancelado';
    }
}
