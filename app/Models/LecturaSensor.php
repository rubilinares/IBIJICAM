<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LecturaSensor extends Model
{
    use HasFactory;
    protected $table = 'lecturas_sensores';
    public function sensor() {
        return $this->belongsTo(Sensor::class, 'sensor_id', 'id');
    }
}
