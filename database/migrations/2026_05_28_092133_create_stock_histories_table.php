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
    Schema::create('stock_histories', function (Blueprint $table) {

        $table->id();

        // RELATION PRODUCT
        $table->foreignId('product_id')
              ->constrained()
              ->cascadeOnDelete();

        // USER YANG MELAKUKAN
        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        // TYPE STOCK
        $table->enum('type', [
            'IN',
            'OUT',
            'ADJUSTMENT'
        ]);

        // JUMLAH
        $table->integer('quantity');

        // STOCK SEBELUM
        $table->integer('stock_before');

        // STOCK SETELAH
        $table->integer('stock_after');

        // KETERANGAN
        $table->text('note')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_histories');
    }
};
