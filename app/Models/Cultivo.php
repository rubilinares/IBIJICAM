<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cultivo extends Model
{
    use HasFactory;
    protected $table = 'cultivos';
    protected $fillable = [
    'nombre', 'descripcion', 'min_humedad', 'max_humedad',
    'min_luminosidad', 'max_luminosidad', 'min_temperatura',
    'max_temperatura', 'tiempo_crecimiento', 'tiempo_vida',
    'tipo_sembrado', 'imagen', 'tipo_cultivo_id', 'sensor_id',
];
    public function tipocultivo() {
        return $this->belongsTo(TipoCultivo::class, 'tipo_cultivo_id', 'id');
    }
    public function cultivoscamas() {
        return $this->hasMany(CultivoCama::class, 'cultivo_id', 'id');
    }
}
