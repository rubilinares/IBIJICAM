<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CultivoCama extends Model
{
    use HasFactory;
    protected $table = 'cultivos_camas';
    public function cultivo() {
        return $this->belongsTo(Cultivo::class, 'cultivo_id', 'id');
    }
    public function cama() {
        return $this->belongsTo(Cama::class, 'cama_id', 'id');
    }
}
