<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('rental_accessories_rentals')) {
            return;
        }

        Schema::create('rental_accessories_rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('accessory_id')->constrained('rental_accessories')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->timestamps();
            $table->unique(['rental_id', 'accessory_id']);
        });
    }

    public function down(): void
    {
        // Keep rental accessory history.
    }
};
