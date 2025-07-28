<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('invoice_id')->nullable();
            $table->char('hs_code', 8);
            $table->string('product_code', 50);
            $table->string('product_description', 255);
            $table->decimal('rate', 12, 2);
            $table->integer('uom');
            $table->decimal('quantity', 12, 2);
            $table->decimal('value_sales_excluding_st', 12, 2);
            $table->decimal('sales_tax_applicable', 12, 2);
            $table->decimal('retail_price', 12, 2);
            $table->decimal('st_withheld_at_source', 12, 2)->nullable();
            $table->decimal('extra_tax', 12, 2)->nullable();
            $table->decimal('further_tax', 12, 2)->nullable();
            $table->integer('sro_schedule_no')->nullable();
            $table->decimal('fed_payable', 12, 2)->nullable();
            $table->decimal('withholding_income_tax_applicable', 12, 2)->nullable();
            $table->decimal('wh_it_1', 12, 2)->nullable();
            $table->decimal('wh_it_2', 12, 2)->nullable();
            $table->string('wh_it_section_1', 50)->nullable();
            $table->string('wh_it_section_2', 50)->nullable();
            $table->decimal('total_values', 12, 2);
            $table->decimal('cvt', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
