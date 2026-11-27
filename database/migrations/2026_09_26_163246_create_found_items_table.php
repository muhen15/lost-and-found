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
        Schema::create('found_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('cascade');

            $table->string('item_name');
            $table->text('description')->nullable();
            $table->string('color')->nullable();
            $table->string('found_location');
            $table->date('found_date');
            $table->string('photo')->nullable();

            $table->enum('status', [
                'dilaporkan',
                'diverifikasi',
                'diklaim',
                'dikembalikan',
                'selesai'
            ])->default('dilaporkan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('found_items');
    }
};