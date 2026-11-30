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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();
            $table->dateTime('registration_start');
            $table->dateTime('registration_end');
            $table->dateTime('announcement_date')->nullable();
            $table->unsignedInteger('target_quota')->default(40);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('event_divisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('target_quota')->default(10);
            $table->text('job_description')->nullable();
            $table->text('special_requirements')->nullable();
            $table->timestamps();
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_first_choice_id')->constrained('event_divisions');
            $table->foreignId('division_second_choice_id')->nullable()->constrained('event_divisions');
            
            // Isian Manual Mahasiswa
            $table->unsignedInteger('current_semester');
            $table->string('study_program');
            $table->text('motivation');
            $table->text('organizational_experience')->nullable();
            $table->string('portfolio_link')->nullable();

            // Berkas Upload Manual
            $table->string('ktm_file_path');
            $table->string('krs_file_path');
            $table->string('photo_file_path');
            $table->string('commitment_letter_path');

            // Status Seleksi 2 Tahap
            $table->enum('status', [
                'menunggu_berkas',
                'lolos_berkas',
                'tidak_lolos_berkas',
                'menunggu_wawancara',
                'lolos_wawancara',
                'tidak_lolos_wawancara'
            ])->default('menunggu_berkas');

            // Catatan Review Berkas (Tahap 1)
            $table->foreignId('berkas_reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('berkas_review_notes')->nullable();
            $table->dateTime('berkas_reviewed_at')->nullable();

            $table->timestamps();
        });

        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('interviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('scheduled_at');
            $table->enum('method', ['offline', 'online'])->default('offline');
            $table->string('location_details'); // Ruang Lab / Link Meet

            // Penilaian Tahap 2
            $table->unsignedInteger('score')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_conducted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('event_divisions');
        Schema::dropIfExists('events');
    }
};
