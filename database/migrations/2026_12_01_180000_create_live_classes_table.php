<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Course-wise Live Class.
 *  - start_at / end_at        → ক্লাস কখন থেকে কখন পর্যন্ত চলবে
 *  - enroll_start / enroll_end → এই তারিখের মধ্যে যারা কোর্স কিনেছে শুধু তারাই ক্লাসটা দেখবে
 *  - meeting_link             → অ্যাডমিন পরে দিলেও চলবে, দিলেই ছাত্ররা Join করতে পারবে
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->string('meeting_link', 1000)->nullable();
            $table->date('enroll_start');
            $table->date('enroll_end');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->index(['product_id', 'start_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_classes');
    }
};
