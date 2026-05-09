<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('licence_key')->unique();
            $table->date('purchase_date');
            $table->date('expiry_date');
            $table->enum('status', ['active', 'expired', 'expiring_soon', 'suspended'])->default('active');
            $table->integer('seats')->default(1);
            $table->text('notes')->nullable();
            $table->boolean('alert_sent')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licences');
    }
};
