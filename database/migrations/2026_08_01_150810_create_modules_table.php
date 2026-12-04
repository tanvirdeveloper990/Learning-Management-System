<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->string('name');
            $table->enum('type', ['video', 'audio', 'file'])->default('video');
            $table->string('video_link')->nullable(); // youtube link, type=video হলে
            $table->string('duration')->nullable(); // e.g. "12:30" or minutes
            $table->enum('access_status', ['free', 'paid'])->default('paid');
            $table->integer('serial')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};