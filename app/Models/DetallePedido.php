<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallePedido extends Model
{
    protected $fillable = [
        'pedido_id',
        'platillo_id',
        'cantidad',
        'precio_unitario',
        'subtotal'
    ];

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function platillo(): BelongsTo
    {
        return $this->belongsTo(Platillo::class);
    }
}