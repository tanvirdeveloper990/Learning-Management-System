<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * File-based quiz:
 *  - quiz_questions.type এ নতুন 'file' টাইপ (প্রশ্ন ফাইল + নোট, ছাত্র উত্তর ফাইল আপলোড করবে)
 *  - quiz_question_files      → অ্যাডমিনের দেওয়া প্রশ্নের ফাইল (PDF / image / docx / xls ...)
 *  - quiz_attempt_files       → ছাত্রের আপলোড করা উত্তরের ফাইল
 *  - quiz_user_attempts       → অ্যাডমিনের দেওয়া মার্কস / ফিডব্যাক
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE quiz_questions MODIFY COLUMN `type` ENUM('mcq','text','file') NOT NULL DEFAULT 'mcq'");

        Schema::create('quiz_question_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_question_id')->constrained('quiz_questions')->onDelete('cascade');
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->timestamps();
        });

        Schema::create('quiz_attempt_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('quiz_user_attempts')->onDelete('cascade');
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->timestamps();
        });

        Schema::table('quiz_user_attempts', function (Blueprint $table) {
            $table->decimal('marks', 8, 2)->nullable()->after('skipped_answers');
            $table->decimal('full_marks', 8, 2)->nullable()->after('marks');
            $table->text('feedback')->nullable()->after('full_marks');
            $table->dateTime('reviewed_at')->nullable()->after('feedback');
            $table->unsignedBigInteger('reviewed_by')->nullable()->after('reviewed_at');
        });
    }

    public function down(): void
    {
        Schema::table('quiz_user_attempts', function (Blueprint $table) {
            $table->dropColumn(['marks', 'full_marks', 'feedback', 'reviewed_at', 'reviewed_by']);
        });

        Schema::dropIfExists('quiz_attempt_files');
        Schema::dropIfExists('quiz_question_files');

        DB::statement("DELETE FROM quiz_questions WHERE `type` = 'file'");
        DB::statement("ALTER TABLE quiz_questions MODIFY COLUMN `type` ENUM('mcq','text') NOT NULL DEFAULT 'mcq'");
    }
};
