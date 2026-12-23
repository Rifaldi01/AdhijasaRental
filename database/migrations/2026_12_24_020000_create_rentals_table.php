<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('rentals')) {
            return;
        }

        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('division_id')->nullable()->constrained('rental_divisions')->nullOnDelete();
            $table->longText('item_id')->nullable();
            $table->unsignedBigInteger('accessories_id')->nullable()->index();
            $table->date('tgl_inv')->nullable();
            $table->string('total_invoice', 40)->nullable();
            $table->string('no_inv', 80)->nullable()->unique();
            $table->string('name_company', 160)->nullable();
            $table->text('addres_company')->nullable();
            $table->string('phone_company', 30)->nullable();
            $table->string('no_po', 100)->nullable();
            $table->unsignedBigInteger('nominal_in')->default(0);
            $table->unsignedBigInteger('nominal_out')->nullable();
            $table->unsignedBigInteger('diskon')->nullable();
            $table->unsignedBigInteger('fee')->nullable();
            $table->unsignedBigInteger('biaya_ganti')->nullable();
            $table->unsignedBigInteger('ongkir')->nullable();
            $table->string('date_pays', 100)->nullable();
            $table->date('date_start')->nullable();
            $table->date('date_end')->nullable();
            $table->longText('image')->nullable();
            $table->unsignedTinyInteger('status')->default(0)->index();
            $table->text('keterangan_item')->nullable();
            $table->text('keterangan_acces')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        // Rental records are operational history and are intentionally retained.
    }
};
