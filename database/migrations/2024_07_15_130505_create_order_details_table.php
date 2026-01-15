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
        Schema::create('order_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('order_id')->constrained('orders');
            $table->foreignId('medication_id')->constrained('medications');
            $table->string('md_ques_id')->nullable();
            $table->string('product_name')->nullable();
            $table->string('product_form')->nullable();
            $table->foreignId('dose_id')->constrained('doses');
            $table->string('dose')->nullable();
            $table->integer('frequency_times')->nullable();
            $table->string('frequency')->nullable();
            $table->foreignId('frequency_id')->nullable()->constrained('usage_frequencies');
            $table->foreignId('supply_id')->nullable()->constrained('supply_options');
            $table->integer('no_of_months')->nullable();
            $table->string('shipping_frequency')->nullable();
            $table->decimal('doctor_visit_charges', 8, 2)->nullable();
            $table->boolean('doctor_visit_waived')->nullable();
            $table->decimal('price', 8, 2);
            $table->decimal('amount', 8, 2);
            $table->decimal('sub_total', 8, 2);
            $table->decimal('net_amount', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
