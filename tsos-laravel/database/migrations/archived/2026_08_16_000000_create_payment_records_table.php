<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_records', function (Blueprint $table) {
            $table->id();
            $table->string('randomid')->nullable();
            $table->string('mmp_txn')->nullable();
            $table->string('mer_txn')->nullable();
            $table->string('amt')->nullable();
            $table->string('surcharge')->nullable();
            $table->string('date')->nullable();
            $table->string('bank_txn')->nullable();
            $table->string('discriminator')->nullable();
            $table->string('CardNumber')->nullable();
            $table->string('trans_date')->nullable();
            $table->string('full_name')->nullable();
            $table->string('Email')->nullable();
            $table->string('Mobile')->nullable();
            $table->string('description')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_records');
    }
};
