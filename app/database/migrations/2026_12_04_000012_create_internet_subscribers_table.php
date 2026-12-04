<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internet_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->unsignedInteger('speed_mbps')->nullable();
            $table->decimal('monthly_fee', 10, 2);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('internet_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('subscriber_number', 50)->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('plan_id')->constrained('internet_plans');
            $table->string('account_name', 100);
            $table->text('address')->nullable();
            $table->enum('status', ['active', 'suspended', 'terminated'])->default('active');
            $table->date('connection_date');
            $table->tinyInteger('billing_day')->default(1); // 1-28
            $table->decimal('balance', 10, 2)->default(0); // credit balance
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('subscriber_bills', function (Blueprint $table) {
            $table->id();
            $table->string('bill_number', 50)->unique();
            $table->foreignId('subscriber_id')->constrained('internet_subscribers');
            $table->date('billing_period_start');
            $table->date('billing_period_end');
            $table->decimal('amount_due', 10, 2);
            $table->decimal('penalty_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['unpaid', 'partial', 'paid', 'waived'])->default('unpaid');
            $table->date('due_date');
            $table->timestamps();
        });

        Schema::create('subscriber_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bill_id')->nullable()->constrained('subscriber_bills')->nullOnDelete();
            $table->foreignId('subscriber_id')->constrained('internet_subscribers');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['cash', 'gcash', 'bank_transfer']);
            $table->string('reference_number', 100)->nullable();
            $table->foreignId('collected_by')->constrained('users');
            $table->date('payment_date');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriber_payments');
        Schema::dropIfExists('subscriber_bills');
        Schema::dropIfExists('internet_subscribers');
        Schema::dropIfExists('internet_plans');
    }
};
