<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HSCode extends Model
{
    use HasFactory;

    protected $table = 'hs_codes';

    protected $fillable = [
        'hs_code',
        'description',
    ];

       public function uoms()
    {
        return $this->hasMany(Uom::class, 'hs_code_id', 'id');
    }


        public function invoice_items()
    {
        return $this->hasMany(InvoiceItem::class, 'hs_code', 'id');
    }

}