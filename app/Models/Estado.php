<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    use HasFactory;
    protected $table = 'estados';
    public function sensores() {
        return $this->hasMany(Sensor::class, 'estado_id', 'id');
    }
    public function dispsintels() {
        return $this->hasMany(DispIntel::class, 'estado_id', 'id');
    }
}
