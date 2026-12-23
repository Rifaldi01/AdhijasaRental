<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('customers')) {
            return;
        }

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('no_identity', 40)->unique();
            $table->string('phone', 30)->unique();
            $table->string('phn', 30)->nullable()->unique();
            $table->text('addres');
            $table->json('image')->nullable();
            $table->unsignedInteger('point_rental')->default(0);
            $table->unsignedInteger('point_service')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index('name');
        });
    }

    public function down(): void
    {
        // Intentionally retain customer records on rollback.
    }
};
