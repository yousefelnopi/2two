<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('governorate_id')->constrained()->restrictOnDelete();
            $table->string('customer_name');
            $table->string('email');
            $table->string('phone', 20);
            $table->text('address');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping_fee', 10, 2)->nullable(); // الأدمن يكتبه
            $table->decimal('total', 10, 2)->nullable();
            $table->string('status')->default('new')->index();
            $table->timestamp('invoice_sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
