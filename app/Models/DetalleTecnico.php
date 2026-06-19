<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleTecnico extends Model
{
    use HasFactory;

    protected $table = 'detalle_tecnicos';

    protected $fillable = [
        'cita_id',
        'tecnico_id',
        'diagnostico',
        'trabajo_realizado',
        'repuestos',
        'observacion',
    ];

    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    public function tecnico()
    {
        return $this->belongsTo(Tecnico::class);
    }
}
