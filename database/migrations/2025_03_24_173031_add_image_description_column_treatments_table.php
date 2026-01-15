<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
		Schema::table('treatments', function (Blueprint $table) {
			$table->string('image', 50);
			$table->longText('description');
		});
	}
	public function down(): void {
		Schema::table('treatments', function (Blueprint $table) {
			$table->dropColumn('image');
			$table->dropColumn('description');
		});
	}
};