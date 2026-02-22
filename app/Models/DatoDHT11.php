<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatoDHT11 extends Model
{
    protected $table = 'dht_readings'; // <--- reemplaza con el nombre exacto de tu tabla

    public $timestamps = false; // no tienes created_at ni updated_at

    protected $fillable = ['temperature', 'humidity', 'reading_time'];
}

