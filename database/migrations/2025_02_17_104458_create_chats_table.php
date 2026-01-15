<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void {
		Schema::create('chats', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->string('message_id');
			$table->foreignId('user_id')
				->constrained('users', 'id');
			$table->string('patient_id')
				->foreignId('patient_id')
				->on('patients');
			$table->string('doctor_id');
			$table->string('doctor_first_name');
			$table->string('doctor_last_name');
			$table->string('doctor_photo')
				->nullable();
			$table->longText('last_message');
			$table->timestamps();
			$table->softDeletes();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void {
		Schema::dropIfExists('chats');
	}
};