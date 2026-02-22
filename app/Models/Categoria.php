<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;
    protected $table = 'categorias';
    public function permisos() {
        return $this->hasMany(Permiso::class, 'categoria_id', 'id');
    }
    public function modulos() {
        return $this->hasMany(Modulo::class, 'categoria_id', 'id');
    }
}
