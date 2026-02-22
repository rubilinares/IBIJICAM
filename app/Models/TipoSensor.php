<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoSensor extends Model
{
    use HasFactory;
    protected $table = 'tipos_sensores';
    public function sensores() {
        return $this->hasMany(Sensor::class, 'tipo_sensor_id', 'id');
    }
}
