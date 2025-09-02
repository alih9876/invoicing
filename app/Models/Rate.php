<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rate extends Model
{
    use HasFactory;
    protected $table = 'rates';

    protected $fillable = [
        'rate_id',
        'rate_desc',
        'rate_value',
        'sale_type_id',
    ];

    public function saleType()
    {
        return $this->belongsTo(SaleType::class, 'sale_type_id', 'type_id');
    }

    public function invoice_items()
    {
        return $this->hasMany(InvoiceItem::class, 'rate', 'id');
    }

}