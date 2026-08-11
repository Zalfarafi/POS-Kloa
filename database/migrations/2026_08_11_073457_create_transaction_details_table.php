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
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('transaction_id', 10);
            $table->string('item_type', 20); // 'service' atau 'spare_part'
            $table->string('item_id', 10);
            $table->string('item_name', 100);
            $table->decimal('price', 15, 2);
            $table->integer('quantity');
            $table->string('mechanic_id', 10)->nullable();
            $table->decimal('commission_percentage', 5, 2)->default(0);
            $table->decimal('commission_amount', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('transaction_id')->references('id')->on('transactions');
            $table->foreign('mechanic_id')->references('id')->on('mechanics');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
