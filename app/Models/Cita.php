<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mascota_id',
        'fecha',
        'hora',
        'motivo',
        'estado',
    ];


    
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

     
    public function propietario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
