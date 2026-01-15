<?php

use App\Models\Transaction;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->nullable()->constrained('users')->comment('User');
            $table->string('trx_id')->unique();
            $table->string('cardholder_name');
            $table->string('card_number_last4'); // Store only the last 4 digits
            $table->string('card_type');
            $table->decimal('amount', 10, 2);
            $table->decimal('paymentlync_fee', 10, 2)->nullable();
            $table->decimal('funded_amount', 10, 2)->nullable();
            $table->string('transaction_type');
            $table->string('status');
            $table->longText('status_message');
            $table->string('auth_code')->nullable();
            $table->string('currency', 3)->nullable();
            $table->string('email')->nullable();
            $table->string('customer_name');
            $table->longText('response')->nullable();
            $table->string('address')->comment('Billing Address');
            $table->string('address2')->nullable()->comment('Billing Address');
            $table->string('city')->comment('Billing Address');
            $table->string('state')->comment('Billing Address');
            $table->string('zipcode')->comment('Billing Address');
            $table->string('country')->comment('Billing Address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
