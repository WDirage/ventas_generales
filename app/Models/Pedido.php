<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    protected $fillable = [
        'user_id',
        'codigo_pedido',
        'tipo_entrega',
        'lleva_taper',
        'observaciones',
        'total',
        'estado'
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class);
    }
}