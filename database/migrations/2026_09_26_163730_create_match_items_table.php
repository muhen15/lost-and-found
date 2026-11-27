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
        Schema::create('match_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lost_item_id')
                ->constrained('lost_items')
                ->onDelete('cascade');

            $table->foreignId('found_item_id')
                ->constrained('found_items')
                ->onDelete('cascade');

            $table->decimal('similarity_score', 5, 2);

            $table->enum('status', [
                'pending',
                'accepted',
                'rejected'
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_items');
    }
};