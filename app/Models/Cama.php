<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cama extends Model
{
    use HasFactory;
    protected $table = 'camas';
    public function invernadero() {
        return $this->belongsTo(Invernadero::class, 'invernadero_id', 'id');
    }
    public function dispsintels() {
        return $this->hasMany(DispIntel::class, 'cama_id', 'id');
    }
    public function cultivoscamas() {
        return $this->hasMany(CultivoCama::class, 'cama_id', 'id');
    }
    public function camassensores() {
        return $this->hasMany(CamaSensor::class, 'cama_id', 'id');
    }
}
