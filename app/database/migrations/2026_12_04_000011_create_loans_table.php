<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_number', 50)->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->decimal('principal_amount', 12, 2);
            $table->decimal('interest_rate', 5, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('balance', 12, 2);
            $table->enum('payment_schedule', ['weekly', 'bi-weekly', 'monthly']);
            $table->decimal('installment_amount', 12, 2);
            $table->enum('status', ['active', 'fully_paid', 'defaulted', 'cancelled'])->default('active');
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('loan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->string('description', 255);
            $table->decimal('quantity', 12, 2)->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 12, 2);
        });

        Schema::create('loan_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans');
            $table->unsignedInteger('payment_number');
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['cash', 'gcash', 'bank_transfer']);
            $table->string('reference_number', 100)->nullable();
            $table->decimal('balance_before', 12, 2);
            $table->decimal('balance_after', 12, 2);
            $table->foreignId('collected_by')->constrained('users');
            $table->date('payment_date');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_payments');
        Schema::dropIfExists('loan_items');
        Schema::dropIfExists('loans');
    }
};
