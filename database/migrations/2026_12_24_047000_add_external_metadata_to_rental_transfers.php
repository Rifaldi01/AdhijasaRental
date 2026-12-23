<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rental_transfers', function (Blueprint $table) {
            if (!Schema::hasColumn('rental_transfers','source_division_code')) $table->string('source_division_code',40)->nullable();
            if (!Schema::hasColumn('rental_transfers','destination_division_code')) $table->string('destination_division_code',40)->nullable();
            if (!Schema::hasColumn('rental_transfers','source_system')) $table->string('source_system',40)->nullable();
            if (!Schema::hasColumn('rental_transfers','destination_system')) $table->string('destination_system',40)->nullable();
        });
    }

    public function down(): void
    {
        // Preserve integration metadata.
    }
};
