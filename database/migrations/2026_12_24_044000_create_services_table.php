<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('services')) return;
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->string('customer_name', 160)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('item_name', 160);
            $table->string('serial_number', 120)->nullable()->index();
            $table->text('description');
            $table->string('type', 60);
            $table->unsignedBigInteger('total_invoice')->default(0);
            $table->unsignedBigInteger('nominal_in')->default(0);
            $table->unsignedBigInteger('nominal_out')->nullable();
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('replacement_cost')->default(0);
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->date('date_service');
            $table->date('date_finish')->nullable();
            $table->string('service_type', 80);
            $table->string('invoice_number', 80)->unique();
            $table->date('invoice_date');
            $table->string('status', 20)->default('pending');
            $table->timestamps();
            $table->index(['customer_id', 'date_service']);
        });
    }
    public function down(): void {}
};
