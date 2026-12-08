<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_code', 40)->unique();
            $table->string('borrower_name', 150)->index();
            $table->enum('borrower_type', ['student', 'lecturer', 'staff', 'other']);
            $table->string('borrower_identifier', 60)->nullable();
            $table->string('borrower_phone', 30)->nullable();
            $table->string('borrower_unit', 120)->nullable();
            $table->date('loan_date')->index();
            $table->date('due_date')->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
