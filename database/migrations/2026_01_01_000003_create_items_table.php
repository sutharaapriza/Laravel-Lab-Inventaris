<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code', 40)->unique();
            $table->string('name', 150)->index();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('current_location_id')->constrained('locations')->restrictOnDelete();
            $table->string('brand', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('serial_number', 100)->nullable()->unique();
            $table->date('acquisition_date')->nullable();
            $table->string('acquisition_source', 150)->nullable();
            $table->decimal('acquisition_cost', 15, 2)->nullable();
            $table->enum('condition', ['good', 'minor_damage', 'major_damage'])->default('good')->index();
            $table->enum('operational_status', ['available', 'maintenance', 'lost', 'disposed'])->default('available')->index();
            $table->string('image_path')->nullable();
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
