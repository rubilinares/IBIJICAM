<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistDispIntel extends Model
{
    use HasFactory;
    protected $table = 'histos_disps_intels';
    public function dispintel() {
        return $this->belongsTo(DispIntel::class, 'disp_intel_id', 'id');
    }
}
