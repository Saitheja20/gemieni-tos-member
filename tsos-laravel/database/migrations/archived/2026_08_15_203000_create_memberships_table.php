<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->string('randomid')->nullable();
            $table->string('memberid')->unique(); // e.g. W123 or LM123
            $table->string('fname');
            $table->string('father_husband')->nullable();
            $table->string('email')->nullable();
            $table->string('Mobile')->nullable();
            $table->string('membership'); // 'Applied for Life Member', 'Member in Waiting'
            $table->string('payment_status')->default('NO'); // YES, NO, OFFLINE
            $table->string('pg_joined')->nullable();
            $table->string('pg_dnbyear')->nullable();
            $table->string('Pg_Certificate')->nullable();
            $table->string('lmwpg_college')->nullable();
            $table->string('gender')->nullable();
            $table->date('dob')->nullable();
            $table->string('distric')->nullable();
            $table->text('Present_Address')->nullable();
            $table->text('Permanent_Address')->nullable();
            $table->string('Photo')->nullable();
            $table->integer('approve')->default(0); // 0: pending, 1: approved, -1: rejected
            $table->string('approveddate')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};
