<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name', 9)->unique(); // 2027/2028
            $table->date('start_date')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('registration_waves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('name', 50); // Gelombang 1
            $table->date('opens_at');
            $table->date('closes_at');
            $table->date('announcement_date')->nullable();
            $table->date('re_registration_deadline')->nullable();
            $table->date('classes_start_date')->nullable();
            $table->unsignedInteger('quota')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['opens_at', 'closes_at']);
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->enum('code', ['A', 'B', 'C'])->unique();
            $table->string('slug', 30)->unique();
            $table->string('name', 50);              // Paket A
            $table->string('level_label', 30);       // Setara SD
            $table->string('short_description', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('study_duration', 150)->nullable();
            $table->string('method', 150)->nullable();
            $table->json('facilities')->nullable();
            $table->json('requirements')->nullable();
            $table->json('required_documents')->nullable();
            $table->enum('photo_background', ['merah', 'biru'])->default('biru');
            $table->string('theme_color', 20)->default('#1D4ED8');
            $table->string('image')->nullable();
            $table->string('whatsapp_group_url')->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
        Schema::dropIfExists('registration_waves');
        Schema::dropIfExists('academic_years');
    }
};
