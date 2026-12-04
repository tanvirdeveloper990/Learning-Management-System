<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Notice board:
 *  - notices       → নোটিশের নাম, তারিখ
 *  - notice_files  → এক নোটিশে একাধিক ছবি / PDF (modal এ slide হিসেবে দেখায়)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('notice_date');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->index(['status', 'notice_date']);
        });

        Schema::create('notice_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notice_id')->constrained('notices')->onDelete('cascade');
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->integer('serial')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notice_files');
        Schema::dropIfExists('notices');
    }
};
