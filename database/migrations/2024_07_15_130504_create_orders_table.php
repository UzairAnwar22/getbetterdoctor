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
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->constrained('users')->comment('Patient / Patient');
            $table->string('patient_id')->comment('MDI Patient ID')->nullable();
            $table->string('voucher_id')->comment('MDI Voucher ID')->nullable();
            $table->longText('data')->nullable();
            $table->string('order_no');
            $table->string('tracking_number')->nullable();
            $table->longText('refund_reason')->nullable();
            $table->double('refund_amount', 8, 2)->default(0.00);
            $table->double('total_amount', 8, 2)->default(0.00);
            $table->foreignId('transaction_id')->constrained('transactions')->comment('Transaction Table ID');
            $table->string('trx_id')->comment('Payment Transaction ID');
            $table->date('payment_date')->nullable();
            $table->string('payment_status')->nullable();
            $table->longText('payment_response')->nullable();
            $table->string('last_four_digit')->nullable();
            $table->string('card_number')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('order_status')->default('pending');
            $table->string('address')->comment('Shipping Address');
            $table->string('address2')->nullable()->comment('Shipping Address');
            $table->string('city')->comment('Shipping Address');
            $table->string('state')->comment('Shipping Address');
            $table->string('zipcode')->comment('Shipping Address');
            $table->string('country')->comment('Shipping Address');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
