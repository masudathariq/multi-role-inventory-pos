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
        Schema::create('purchase_details', function (Blueprint $table) {

            $table->id();

            // PURCHASE
            $table->foreignId('purchase_id')
                ->constrained()
                ->cascadeOnDelete();

            // PRODUCT
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            // QUANTITY
            $table->integer('quantity');

            // PRICE
            $table->bigInteger('price');

            // SUBTOTAL
            $table->bigInteger('subtotal');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
    }
};
