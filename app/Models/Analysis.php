<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analysis extends Model
{
    protected $fillable = ['sensor_id','type','start_time','end_time','summary','created_by'];
    protected $casts = ['summary' => 'array'];
}
