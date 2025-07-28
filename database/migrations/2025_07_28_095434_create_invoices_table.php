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
        Schema::create('invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('bpos_id', 50)->nullable();
            $table->tinyInteger('invoice_type'); // 1-4
            $table->date('invoice_date');
            $table->string('ntn_cnic', 20);
            $table->string('buyer_seller_name', 255);
            $table->text('destination_address');
            $table->integer('sale_type');
            $table->decimal('total_sales_tax_applicable', 12, 2)->nullable();
            $table->decimal('total_retail_price', 12, 2);
            $table->decimal('total_st_withheld_at_source', 12, 2)->nullable();
            $table->decimal('total_extra_tax', 12, 2)->nullable();
            $table->decimal('total_fed_payable', 12, 2)->nullable();
            $table->decimal('total_withheld_income_tax', 12, 2)->nullable();
            $table->decimal('total_cvt', 12, 2)->nullable();
            $table->string('distributor_ntn_cnic', 20)->nullable();
            $table->string('distributor_name', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
