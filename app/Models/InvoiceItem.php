<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{

      protected $fillable = [
        'invoice_id',
        'hs_code',
        // 'product_code',
        'product_description',
        'rate',
        'uom',
        'quantity',
        'value_sales_excluding_st',
        'sales_tax_applicable',
        'retail_price',
        'st_withheld_at_source',
        'extra_tax',
        'further_tax',
        'sro_schedule_no',
        'fed_payable',
        'withholding_income_tax_applicable',
        'wh_it_1',
        'wh_it_2',
        'wh_it_section_1',
        'wh_it_section_2',
        'total_values',
        'cvt',
         'item_sr_no',
          'value_of_purchases',
           'st_withheld_as_wh_agent',
            'input_credit_not_allowed',
             'fed_charged',
    ];

    
      public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }


       public function hsCode()
    {
        return $this->belongsTo(HSCode::class, 'hs_code');
    }


       public function rateInfo()
    {
        return $this->belongsTo(Rate::class, 'rate');
    }

}
