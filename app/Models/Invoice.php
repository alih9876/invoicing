<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
      protected $fillable = [
        'bpos_id',
        'invoice_type',
        'ntn_cnic',
        'sale_province',
        'buyer_seller_name',
        'destination_address',
        'sale_type',
        'total_sales_tax_applicable',
        'total_retail_price',
        'total_st_withheld_at_source',
        'total_extra_tax',
        'total_fed_payable',
        'total_withheld_income_tax',
        'total_cvt',
        'invoice_item_details',
        'distributor_ntn_cnic',
        'distributor_name',
        'status',
        'json_response',
        'invoice_date',
    ];

       public function invoice_items()
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }
}
