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
            $table->string('name');
            $table->string('no_identity')->unique();
            $table->string('phone')->unique();
            $table->string('phn')->nullable()->unique();
            $table->text('addres');
            $table->json('image')->nullable();
            $table->unsignedInteger('point_rental')->default(0);
            $table->unsignedInteger('point_service')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        // Intentionally non-destructive. Customer records are operational data.
    }
};
