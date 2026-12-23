<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rental_transfer_details', function (Blueprint $table) {
            if (!Schema::hasColumn('rental_transfer_details','unit')) $table->string('unit',30)->nullable();
            if (!Schema::hasColumn('rental_transfer_details','category_name')) $table->string('category_name',120)->nullable();
            if (!Schema::hasColumn('rental_transfer_details','condition')) $table->string('condition',30)->nullable();
        });
    }
    public function down(): void {}
};
