<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
		Schema::table('usage_frequencies', function (Blueprint $table) {
			$table->integer('quantity')
				->nullable();
			$table->integer('refill')
				->nullable();
		});
	}
	public function down(): void {
		Schema::table('usage_frequencies', function (Blueprint $table) {
			$table->dropColumn('quantity');
			$table->dropColumn('refill');
		});
	}
};