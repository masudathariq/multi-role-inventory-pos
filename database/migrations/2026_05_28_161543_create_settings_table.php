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
        Schema::create('settings', function (Blueprint $table) {

            $table->id();

            // STORE
            $table->string('store_name')->nullable();

            $table->string('store_phone')->nullable();

            $table->text('store_address')->nullable();

            // LOGO
            $table->string('store_logo')->nullable();

            // TAX
            $table->integer('tax_percentage')->default(0);

            // INVOICE
            $table->string('invoice_prefix')->default('INV');

            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
