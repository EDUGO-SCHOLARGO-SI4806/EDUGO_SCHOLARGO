<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pendaftaran beasiswa (scholarship_applications) dan
     * dokumen pendaftar (application_documents) sebagai fondasi terpadu FR-08, FR-09, FR-10, dan FR-11.
     */
    public function up(): void
    {
        if (!Schema::hasTable('scholarship_applications')) {
            Schema::create('scholarship_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('registration_code', 40)->nullable()->unique();
                $table->enum('status', [
                    'draft',
                    'submitted',
                    'verified',
                    'revision',
                    'passed',
                    'failed',
                ])->default('submitted');
                $table->text('motivation')->nullable();
                $table->text('reviewer_note')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();

                $table->index(['scholarship_id', 'status']);
                $table->index(['user_id', 'status']);
            });
        }

        if (!Schema::hasTable('application_documents')) {
            Schema::create('application_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('scholarship_application_id')
                    ->constrained('scholarship_applications')
                    ->cascadeOnDelete();
                $table->foreignId('required_document_id')
                    ->nullable()
                    ->constrained('required_documents')
                    ->nullOnDelete();
                $table->string('document_name', 150);
                $table->string('file_path');
                $table->string('original_name')->nullable();
                $table->string('mime_type', 100)->nullable();
                $table->unsignedInteger('file_size')->nullable();
                $table->enum('verification_status', ['pending', 'valid', 'invalid'])->default('pending');
                $table->text('verification_note')->nullable();
                $table->timestamps();

                $table->index(['scholarship_application_id', 'verification_status'], 'app_docs_app_status_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('application_documents');
        Schema::dropIfExists('scholarship_applications');
    }
};
