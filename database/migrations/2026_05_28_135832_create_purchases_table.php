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
        Schema::create('purchases', function (Blueprint $table) {

            $table->id();

            // SUPPLIER
            $table->foreignId('supplier_id')
                ->constrained()
                ->cascadeOnDelete();

            // USER
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // INVOICE
            $table->string('invoice_number')->unique();

            // TOTAL
            $table->bigInteger('total_amount')->default(0);

            // DATE
            $table->date('purchase_date');

            // NOTE
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
