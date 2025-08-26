<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SaleType extends Model
{
    use HasFactory;

    protected $table = 'sale_types';

    protected $fillable = [
        'type_id',
        'Desc',
    ];


     public function rates()
    {
        return $this->hasMany(Rate::class, 'sale_type_id', 'type_id');
    }

}
