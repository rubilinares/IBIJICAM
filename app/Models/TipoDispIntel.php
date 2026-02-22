<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDispIntel extends Model
{
    use HasFactory;
    protected $table = 'tipos_disps_intels';
    public function dispsintels() {
        return $this->hasMany(DispIntel::class, 'tipo_disp_intel_id', 'id');
    }
}
