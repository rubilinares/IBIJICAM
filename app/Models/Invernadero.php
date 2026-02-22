<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invernadero extends Model
{
    use HasFactory;
    /* protected $table = 'invernadero'; */
        protected $table = 'invernaderos';
        public function camas() {
            return $this->hasMany(Cama::class, 'invernadero_id', 'id');
        }
}
