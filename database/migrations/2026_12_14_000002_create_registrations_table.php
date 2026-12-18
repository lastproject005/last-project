<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('registration_number', 20)->nullable()->unique();
            $table->foreignId('program_id')->constrained();
            $table->foreignId('registration_wave_id')->constrained();
            $table->enum('status', ['draft', 'submitted', 'verifying', 'needs_revision', 'verified', 'accepted', 'rejected', 're_registered'])
                ->default('draft')->index();
            $table->char('draft_token', 64)->nullable()->index();
            $table->unsignedTinyInteger('current_step')->default(1);

            // A. Data diri
            $table->char('nik', 16)->nullable()->index();
            $table->char('kk_number', 16)->nullable();
            $table->string('full_name', 150)->nullable();
            $table->string('nickname', 50)->nullable();
            $table->enum('gender', ['L', 'P'])->nullable();
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 30)->nullable();
            $table->enum('citizenship', ['WNI', 'WNA'])->nullable();
            $table->unsignedTinyInteger('child_order')->nullable();
            $table->unsignedTinyInteger('siblings_total')->nullable();
            $table->unsignedTinyInteger('sibling_count')->nullable();
            $table->unsignedTinyInteger('step_siblings')->nullable();
            $table->unsignedTinyInteger('adopted_siblings')->nullable();
            $table->enum('orphan_status', ['tidak', 'yatim', 'piatu', 'yatim_piatu'])->nullable();
            $table->string('daily_language', 50)->nullable();
            $table->enum('blood_type', ['A', 'B', 'AB', 'O', 'tidak_tahu'])->nullable();

            // B. Tempat tinggal
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('living_with', 50)->nullable();
            $table->decimal('distance_km', 5, 2)->nullable();

            // C. Kesehatan
            $table->decimal('height_cm', 5, 1)->nullable();
            $table->decimal('weight_kg', 5, 1)->nullable();
            $table->string('illness', 150)->nullable();
            $table->string('physical_abnormality', 150)->nullable();
            $table->string('physical_skill', 150)->nullable();

            // Kegemaran
            $table->string('hobby', 100)->nullable();
            $table->string('ambition', 100)->nullable();
            $table->string('art', 100)->nullable();
            $table->string('sport', 100)->nullable();

            // J. Keterangan saat ini (Paket B/C)
            $table->enum('current_activity', ['bekerja', 'mondok', 'tidak'])->nullable();
            $table->date('activity_started_at')->nullable();
            $table->string('institution_name', 150)->nullable();
            $table->text('institution_address')->nullable();
            $table->string('social_facebook', 100)->nullable();
            $table->string('social_instagram', 100)->nullable();
            $table->string('social_tiktok', 100)->nullable();

            // Pernyataan
            $table->string('signed_place', 100)->nullable();
            $table->date('signed_date')->nullable();
            $table->string('signer_name', 150)->nullable();
            $table->timestamp('statement_agreed_at')->nullable();
            $table->unsignedTinyInteger('age_at_registration')->nullable();

            // Proses panitia
            $table->text('admin_note')->nullable();
            $table->date('revision_deadline')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verification_started_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('announced_at')->nullable();
            $table->timestamp('re_registered_at')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('registration_schools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->unique()->constrained()->cascadeOnDelete();
            // Paket A
            $table->string('new_school_name', 150)->nullable();
            $table->string('kindergarten_name', 150)->nullable();
            $table->string('transfer_grade', 50)->nullable();
            $table->date('transfer_accepted_date')->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable();
            $table->string('continued_to', 150)->nullable();
            // Paket B/C
            $table->string('graduated_from', 150)->nullable();
            $table->string('study_length', 50)->nullable();
            $table->string('transfer_reason', 150)->nullable();
            $table->string('accepted_grade', 50)->nullable();
            $table->string('accepted_group', 50)->nullable();
            $table->date('accepted_date')->nullable();
            $table->string('graduation_status', 50)->nullable();
            // Bersama
            $table->string('sttb_date_number', 150)->nullable();
            $table->string('transfer_school', 150)->nullable();
            $table->date('left_date')->nullable();
            $table->string('left_reason', 150)->nullable();
            $table->string('certificate_number', 150)->nullable();
            $table->string('scholarship', 150)->nullable();
            $table->timestamps();
        });

        Schema::create('registration_parents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['ayah', 'ibu', 'wali']);
            $table->string('name', 150)->nullable();
            $table->string('relationship', 50)->nullable();
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 30)->nullable();
            $table->enum('citizenship', ['WNI', 'WNA'])->nullable();
            $table->string('education', 30)->nullable();
            $table->string('occupation', 150)->nullable();
            $table->unsignedInteger('monthly_income')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->boolean('is_alive')->nullable();
            $table->timestamps();
            $table->unique(['registration_id', 'type']);
        });

        Schema::create('registration_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['akta', 'kk', 'foto', 'ijazah']);
            $table->string('disk', 20)->default('local');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedInteger('size_kb');
            $table->enum('review_status', ['pending', 'ok', 'revision'])->default('pending');
            $table->string('revision_note', 255)->nullable();
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamps();
            $table->unique(['registration_id', 'type']);
        });

        Schema::create('registration_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20);
            $table->text('note')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->index(['registration_id', 'created_at']);
        });

        Schema::create('registration_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_sequences');
        Schema::dropIfExists('registration_status_logs');
        Schema::dropIfExists('registration_documents');
        Schema::dropIfExists('registration_parents');
        Schema::dropIfExists('registration_schools');
        Schema::dropIfExists('registrations');
    }
};
