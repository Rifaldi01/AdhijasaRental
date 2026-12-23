<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the rental domain in isolated table names.
     *
     * Existing application tables are intentionally not altered. This lets the
     * project adopt the RentalApp domain without renaming or deleting current data.
     */
    public function up(): void
    {
        if (! Schema::hasTable('rental_categories')) {
            Schema::create('rental_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('slug', 140)->unique();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('rental_divisions')) {
            Schema::create('rental_divisions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 30)->unique();
                $table->string('name', 120);
                $table->string('phone', 30)->nullable();
                $table->text('address')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('rental_accessories')) {
            Schema::create('rental_accessories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained('rental_categories')->nullOnDelete();
                $table->string('code', 50)->unique();
                $table->string('name', 160);
                $table->string('unit', 30)->default('pcs');
                $table->unsignedInteger('stock')->default(0);
                $table->unsignedInteger('minimum_stock')->default(0);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
                $table->index(['name', 'is_active']);
            });
        }

        if (! Schema::hasTable('rental_items')) {
            Schema::create('rental_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained('rental_categories')->nullOnDelete();
                $table->foreignId('division_id')->nullable()->constrained('rental_divisions')->nullOnDelete();
                $table->string('asset_code', 60)->unique();
                $table->string('name', 160);
                $table->string('serial_number', 120)->unique();
                $table->string('image_path')->nullable();
                $table->string('condition', 30)->default('good');
                $table->string('status', 30)->default('available');
                $table->text('description')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index(['status', 'division_id']);
            });
        }

        if (! Schema::hasTable('rental_accessory_stocks')) {
            Schema::create('rental_accessory_stocks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('accessory_id')->constrained('rental_accessories')->cascadeOnDelete();
                $table->foreignId('division_id')->constrained('rental_divisions')->cascadeOnDelete();
                $table->unsignedInteger('quantity')->default(0);
                $table->unsignedInteger('reserved_quantity')->default(0);
                $table->timestamps();
                $table->unique(['accessory_id', 'division_id'], 'rental_accessory_division_unique');
            });
        }

        if (! Schema::hasTable('rental_stock_movements')) {
            Schema::create('rental_stock_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('accessory_id')->constrained('rental_accessories')->cascadeOnDelete();
                $table->foreignId('division_id')->nullable()->constrained('rental_divisions')->nullOnDelete();
                $table->string('movement_type', 30);
                $table->unsignedInteger('quantity');
                $table->unsignedInteger('stock_before');
                $table->unsignedInteger('stock_after');
                $table->string('reference_type', 80)->nullable();
                $table->unsignedBigInteger('reference_id')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->index(['reference_type', 'reference_id']);
                $table->index(['accessory_id', 'created_at']);
            });
        }

        if (! Schema::hasTable('rental_transfers')) {
            Schema::create('rental_transfers', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('transfer_number', 60)->unique();
                $table->foreignId('source_division_id')->nullable()->constrained('rental_divisions')->nullOnDelete();
                $table->foreignId('destination_division_id')->nullable()->constrained('rental_divisions')->nullOnDelete();
                $table->string('status', 24)->default('pending');
                $table->text('notes')->nullable();
                $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('shipped_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('shipped_at')->nullable();
                $table->timestamp('received_at')->nullable();
                $table->timestamps();
                $table->index(['status', 'created_at']);
            });
        }

        if (! Schema::hasTable('rental_transfer_details')) {
            Schema::create('rental_transfer_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transfer_id')->constrained('rental_transfers')->cascadeOnDelete();
                $table->string('item_type', 20);
                $table->unsignedBigInteger('item_id');
                $table->string('item_code', 60)->nullable();
                $table->string('item_name', 160);
                $table->string('serial_number', 120)->nullable();
                $table->unsignedInteger('requested_quantity')->default(1);
                $table->unsignedInteger('approved_quantity')->default(0);
                $table->unsignedInteger('shipped_quantity')->default(0);
                $table->unsignedInteger('received_quantity')->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->index(['item_type', 'item_id']);
                $table->index('serial_number');
            });
        }

        if (! Schema::hasTable('integration_partners')) {
            Schema::create('integration_partners', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('code', 40)->unique();
                $table->string('name', 120);
                $table->string('base_url')->nullable();
                $table->string('status', 20)->default('inactive');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('integration_mappings')) {
            Schema::create('integration_mappings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('partner_id')->constrained('integration_partners')->cascadeOnDelete();
                $table->string('entity_type', 40);
                $table->string('local_identifier', 120);
                $table->string('external_identifier', 120);
                $table->timestamps();
                $table->unique(['partner_id', 'entity_type', 'local_identifier'], 'integration_mapping_local_unique');
                $table->unique(['partner_id', 'entity_type', 'external_identifier'], 'integration_mapping_external_unique');
            });
        }

        if (! Schema::hasTable('integration_requests')) {
            Schema::create('integration_requests', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('request_number', 60)->unique();
                $table->foreignId('partner_id')->constrained('integration_partners')->cascadeOnDelete();
                $table->string('direction', 12);
                $table->string('requesting_system', 60);
                $table->string('fulfilling_system', 60);
                $table->string('status', 24)->default('pending');
                $table->string('idempotency_key', 120)->nullable()->unique();
                $table->text('notes')->nullable();
                $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                $table->index(['direction', 'status']);
            });
        }

        if (! Schema::hasTable('integration_request_details')) {
            Schema::create('integration_request_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('integration_request_id')->constrained('integration_requests')->cascadeOnDelete();
                $table->string('item_type', 20);
                $table->string('local_identifier', 120)->nullable();
                $table->string('external_identifier', 120)->nullable();
                $table->string('serial_number', 120)->nullable();
                $table->string('item_name', 160);
                $table->unsignedInteger('requested_quantity')->default(1);
                $table->unsignedInteger('approved_quantity')->default(0);
                $table->unsignedInteger('fulfilled_quantity')->default(0);
                $table->timestamps();
                $table->index(['item_type', 'serial_number']);
            });
        }

        if (! Schema::hasTable('integration_outbox')) {
            Schema::create('integration_outbox', function (Blueprint $table) {
                $table->id();
                $table->uuid('event_uuid')->unique();
                $table->foreignId('partner_id')->nullable()->constrained('integration_partners')->nullOnDelete();
                $table->string('event_type', 100);
                $table->string('aggregate_type', 80);
                $table->string('aggregate_id', 120);
                $table->json('payload');
                $table->string('status', 20)->default('pending');
                $table->unsignedSmallInteger('attempts')->default(0);
                $table->timestamp('available_at')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->text('last_error')->nullable();
                $table->timestamps();
                $table->index(['status', 'available_at']);
            });
        }

        if (! Schema::hasTable('integration_logs')) {
            Schema::create('integration_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('partner_id')->nullable()->constrained('integration_partners')->nullOnDelete();
                $table->string('event', 100);
                $table->string('status', 20)->default('pending');
                $table->string('idempotency_key', 120)->nullable()->unique();
                $table->json('request_payload')->nullable();
                $table->json('response_payload')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamps();
                $table->index(['event', 'status']);
            });
        }
    }

    /**
     * Deliberately non-destructive: rollback must not erase operational records.
     * If a schema rollback is required, take a backup and remove these tables
     * through a separately reviewed maintenance migration.
     */
    public function down(): void
    {
        // Intentionally empty to protect existing and newly entered business data.
    }
};
