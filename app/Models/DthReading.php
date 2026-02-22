<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DthReading extends Model
{
    protected $table = 'lecturas_sensores'; 
    protected $fillable = ['valor', 'sensor_id', 'hora_lectura']; 
    public $timestamps = true; 
}