<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rental_transfers', function (Blueprint $table) {
            if (!Schema::hasColumn('rental_transfers','external_request_id')) {
                $table->string('external_request_id',120)->nullable()->unique();
            }
        });
    }
    public function down(): void {}
};
