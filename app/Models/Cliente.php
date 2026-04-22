<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class Cliente extends Model implements Auditable
{
    use SoftDeletes, AuditableTrait;

    protected $guarded = [];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /**
     * Get the document with mask (CPF or CNPJ)
     */
    public function getDocumentoFormatadoAttribute(): string
    {
        $doc = preg_replace('/[^0-9]/', '', $this->documento);
        
        if (strlen($doc) === 11) {
            return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $doc);
        }
        
        if (strlen($doc) === 14) {
            return preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $doc);
        }
        
        return $this->documento;
    }
}
