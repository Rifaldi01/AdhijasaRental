<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('maintenance_accessories')) return;
        Schema::create('maintenance_accessories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('accessory_id')->constrained('rental_accessories')->restrictOnDelete();
            $table->foreignId('division_id')->constrained('rental_divisions')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->text('description')->nullable();
            $table->string('status', 20)->default('open');
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void {}
};
