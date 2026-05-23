<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('phone', 20)->nullable();
            $table->string('email')->unique();
            $table->text('address')->nullable();
            $table->date('payment_date')->nullable();
            $table->decimal('total_amount', 10, 2)->nullable()->default(0.00);
            $table->decimal('payment', 10, 2)->nullable()->default(0.00);
            $table->decimal('due', 10, 2)->nullable()->default(0.00);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
