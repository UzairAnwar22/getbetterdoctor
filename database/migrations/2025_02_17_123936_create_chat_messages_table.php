<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void {
		Schema::create('chat_messages', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->foreignId('chat_id', 'id')
				->constrained('chats');
			$table->string('message_id');
			$table->longText('message');
			$table->boolean('is_sent_by_patient')
				->default(0);
			$table->timestamps();
			$table->softDeletes();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void{
		Schema::dropIfExists('chat_messages');
	}
};