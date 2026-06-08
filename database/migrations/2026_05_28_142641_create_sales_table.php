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
        Schema::create('sales', function (Blueprint $table) {

            $table->id();

            // USER / KASIR
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // INVOICE
            $table->string('invoice_number')->unique();

            // TOTAL
            $table->bigInteger('total_amount')->default(0);

            // PAYMENT
            $table->bigInteger('payment_amount')->default(0);

            // CHANGE
            $table->bigInteger('change_amount')->default(0);

            // DATE
            $table->date('sale_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
