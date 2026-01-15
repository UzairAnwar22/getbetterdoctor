<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
		Schema::table('medications', function (Blueprint $table) {
			$table->string('title', 150);
			$table->longText('short_description');
			$table->longText('full_description');
			$table->longText('drug_safety_info');
			$table->longText('stats');
			$table->json('faqs');
		});
	}
	public function down(): void {
		Schema::table('medications', function (Blueprint $table) {
			$table->dropColumn('title');
			$table->dropColumn('short_description');
			$table->dropColumn('full_description');
			$table->dropColumn('drug_safety_info');
			$table->dropColumn('stats');
			$table->dropColumn('faqs');
		});
	}
};