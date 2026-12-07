<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinancialTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_report_id')->constrained('financial_reports')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('financial_categories')->onDelete('restrict');
            $table->string('transaction_code', 50);
            $table->date('transaction_date');
            $table->enum('type', ['income', 'expense']);
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->string('source_or_recipient');
            $table->string('evidence_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('financial_transactions');
    }
}
