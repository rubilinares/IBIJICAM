<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoCultivo extends Model
{
    use HasFactory;
    protected $table = 'tipos_cultivos';
    public function cultivos() {
        return $this->hasMany(Cultivo::class, 'tipo_cultivo_id', 'id');
    }
}
