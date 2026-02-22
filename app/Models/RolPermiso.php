<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolPermiso extends Model
{
    use HasFactory;
    protected $table = 'roles_permisos';
    public function rol() {
        return $this->belongsTo(Rol::class, 'rol_id', 'id');
    }
    public function permiso() {
        return $this->belongsTo(Permiso::class, 'permiso_id', 'id');
    }
}
