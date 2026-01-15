<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void {
    Schema::create('app_settings', function (Blueprint $table) {
      $table->id();
      $table->string('tiktok_url')
        ->nullable();
      $table->boolean('is_tiktok_url_enabled')
				->default(true);
      $table->string('x_url')
        ->nullable();
      $table->boolean('is_x_url_enabled')
				->default(true);
      $table->string('pinterest_url')
        ->nullable();
      $table->boolean('is_pinterest_url_enabled')
				->default(true);
      $table->string('youtube_url')
        ->nullable();
      $table->boolean('is_youtube_url_enabled')
				->default(true);
      $table->string('fb_url')
        ->nullable();
      $table->boolean('is_fb_url_enabled')
				->default(true);
      $table->string('insta_url')
        ->nullable();
      $table->boolean('is_insta_url_enabled')
				->default(true);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void {
    Schema::dropIfExists('app_settings');
  }
};