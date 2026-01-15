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
        // Create the medications table
        Schema::create('medications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('treatment_id')->constrained('treatments')->onDelete('cascade');
            $table->string('name', 255);
            $table->string('short_desc');
            $table->longText('description');
            $table->string('generic_name', 255);
            $table->string('generic_form', 255);
            $table->string('generic_desc', 255)->nullable();
            $table->string('md_ques_id', 255);
            $table->longText('image')->nullable();
            $table->boolean('is_most_popular')->default(false);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Create the medication doses table
        Schema::create('doses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('medication_id');
            $table->string('dose_title', 25);
            $table->decimal('price_per_dose', 8, 2);
            $table->boolean('is_most_popular')->default(false);
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->foreign('medication_id')->references('id')->on('medications')->onDelete('cascade');
        });

        // Create the usage frequency table
        Schema::create('usage_frequencies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dose_id');
            $table->integer('frequency_times')->default(1);
            $table->string('frequency')->default('month');
            $table->boolean('is_most_popular')->default(false);
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->foreign('dose_id')->references('id')->on('doses')->onDelete('cascade');
        });

        // Create the supply options table
        Schema::create('supply_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usage_frequency_id');
            $table->string('no_of_months')->default(1);
            $table->string('shipping_frequency')->default('monthly');
            $table->boolean('is_most_popular')->default(false);
            $table->boolean('doctor_visit_waived')->default(false);
            $table->decimal('doctor_visit_charges', 8, 2)->default(0.00);
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->foreign('usage_frequency_id')->references('id')->on('usage_frequencies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supply_options');
        Schema::dropIfExists('usage_frequencies');
        Schema::dropIfExists('doses');
        Schema::dropIfExists('medications');
    }
};
