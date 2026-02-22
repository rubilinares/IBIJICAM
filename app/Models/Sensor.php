<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensor extends Model
{
    use HasFactory;
    protected $table = 'sensores';
     protected $fillable = [
    'nombre',
    'numero_serie',
    'modelo',
    'descripcion',
    'topic',
    'tipo_sensor_id',
    'estado_id',
    'cultivoid',
];

    public function tiposensor() {
        return $this->belongsTo(TipoSensor::class, 'tipo_sensor_id', 'id');
    }
    public function estado() {
        return $this->belongsTo(Estado::class, 'estado_id', 'id');
    }
    public function lecturassensores() {
        return $this->hasMany(LecturaSensor::class, 'sensor_id', 'id');
    }
    public function camassensores() {
        return $this->hasMany(CamaSensor::class, 'sensor_id', 'id');
    }
}
