<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('rental_divisis')) {
            Schema::create('rental_divisis', function (Blueprint $table) {
                $table->id();
                $table->foreignId('source_division_id')->constrained('rental_divisions')->restrictOnDelete();
                $table->foreignId('divisi_id')->constrained('rental_divisions')->restrictOnDelete();
                $table->json('item_id')->nullable();
                $table->string('kode_pinjaman',80)->unique();
                $table->text('description')->nullable();
                $table->string('status',20)->default('pending');
                $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('dispatched_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('dispatched_at')->nullable();
                $table->timestamp('returned_at')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('rental_divisi_details')) {
            Schema::create('rental_divisi_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('rental_divisi_id')->constrained('rental_divisis')->cascadeOnDelete();
                $table->foreignId('accessories_id')->constrained('rental_accessories')->restrictOnDelete();
                $table->unsignedInteger('qty');
                $table->unsignedInteger('returned_qty')->default(0);
                $table->string('status',20)->default('pending');
                $table->timestamps();
                $table->unique(['rental_divisi_id','accessories_id']);
            });
        }
    }
    public function down(): void {}
};
