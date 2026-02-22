<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DispIntel extends Model
{
    use HasFactory;
    protected $table = 'disps_intels';
    public function tipodispintel() {
        return $this->belongsTo(TipoDispIntel::class, 'tipo_disp_intel_id', 'id');
    }
    public function cama() {
        return $this->belongsTo(Cama::class, 'cama_id', 'id');
    }
    public function estado() {
        return $this->belongsTo(Estado::class, 'estado_id', 'id');
    }
    public function histosdispsintels() {
        return $this->hasMany(HistDispIntel::class, 'disp_intel_id', 'id');
    }
}
