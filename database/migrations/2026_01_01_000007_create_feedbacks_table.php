<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedbacksTable extends Migration
{
    public function up()
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 50)->unique();
            $table->string('sender_name');
            $table->string('sender_email');
            $table->string('sender_phone', 30)->nullable();
            $table->string('organization')->nullable();
            $table->string('category', 80);
            $table->foreignId('financial_report_id')->nullable()->constrained('financial_reports')->nullOnDelete();
            $table->string('subject');
            $table->text('message');
            $table->enum('status', ['baru', 'diproses', 'dijawab', 'arsip'])->default('baru');
            $table->text('admin_reply')->nullable();
            $table->boolean('is_public')->default(false);
            $table->foreignId('replied_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('feedbacks');
    }
}
