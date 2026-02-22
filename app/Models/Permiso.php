<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    use HasFactory;
    protected $table = 'permisos';
    public function rolespermisos() {
        return $this->hasMany(RolPermiso::class, 'permiso_id', 'id');
    }
    public function categoria() {
        return $this->belongsTo(Categoria::class, 'categoria_id', 'id');
    }
    public function modulo() {
        return $this->belongsTo(Modulo::class, 'modulo_id', 'id');
    }
}
