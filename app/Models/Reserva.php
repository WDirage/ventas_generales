<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    protected $fillable = [
        'user_id',
        'platillo_id',
        'cantidad',
        'tipo_entrega',
        'lleva_taper',
        'total',
        'estado'
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function platillo(): BelongsTo
    {
        return $this->belongsTo(Platillo::class);
    }
}