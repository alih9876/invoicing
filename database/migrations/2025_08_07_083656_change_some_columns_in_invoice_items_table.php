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
        Schema::table('invoice_items', function (Blueprint $table) {
             $table->integer('item_sr_no')->nullable();
             $table->decimal('cvt')->nullable()->change();
            $table->decimal('value_of_purchases',10,2)->nullable();
            $table->decimal('st_withheld_as_wh_agent',10,2)->nullable();
            $table->decimal('input_credit_not_allowed',10,2)->nullable();
             $table->decimal('fed_charged',10,2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
              $table->dropColumn('item_sr_no');
               $table->dropColumn('value_of_purchases');
                $table->dropColumn('st_withheld_as_wh_agent');
                  $table->dropColumn('input_credit_not_allowed');
                  $table->dropColumn('fed_charged');
        });
    }
};
