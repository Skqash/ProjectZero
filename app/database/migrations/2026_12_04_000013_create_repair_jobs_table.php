<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('repair_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_number', 50)->unique();
            $table->foreignId('repair_category_id')->constrained('repair_categories');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('customer_name', 100)->nullable(); // walk-in without account
            $table->string('customer_phone', 50)->nullable();
            $table->string('device_type', 100);
            $table->string('device_brand', 100)->nullable();
            $table->string('device_model', 100)->nullable();
            $table->string('serial_number', 100)->nullable();
            $table->text('problem_description');
            $table->text('diagnosis')->nullable();
            $table->decimal('estimated_cost', 10, 2)->nullable();
            $table->decimal('final_cost', 10, 2)->nullable();
            $table->enum('status', [
                'received',
                'diagnosing',
                'waiting_parts',
                'in_repair',
                'for_pickup',
                'released',
                'cancelled'
            ])->default('received');
            $table->enum('priority', ['normal', 'urgent'])->default('normal');
            $table->foreignId('received_by')->constrained('users');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('received_at')->useCurrent();
            $table->date('estimated_completion')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->foreignId('released_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('warranty_days')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('repair_job_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('repair_jobs')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('description', 255);
            $table->decimal('quantity', 10, 2)->default(1);
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_price', 10, 2);
        });

        Schema::create('repair_job_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('repair_jobs');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['cash', 'gcash', 'bank_transfer']);
            $table->string('reference_number', 100)->nullable();
            $table->foreignId('collected_by')->constrained('users');
            $table->date('payment_date');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('repair_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('repair_jobs')->cascadeOnDelete();
            $table->string('from_status', 50)->nullable();
            $table->string('to_status', 50);
            $table->text('notes')->nullable();
            $table->foreignId('changed_by')->constrained('users');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_status_logs');
        Schema::dropIfExists('repair_job_payments');
        Schema::dropIfExists('repair_job_parts');
        Schema::dropIfExists('repair_jobs');
        Schema::dropIfExists('repair_categories');
    }
};
