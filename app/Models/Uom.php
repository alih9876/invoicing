<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Uom extends Model
{
    use HasFactory;
    protected $table = 'uoms';

     protected $fillable = [
        'uom_id',
        'uom_desc',
        'hs_code_id',
    ];

    public function hsCode()
    {
        return $this->belongsTo(HSCode::class, 'hs_code_id', 'id');
    }

}
