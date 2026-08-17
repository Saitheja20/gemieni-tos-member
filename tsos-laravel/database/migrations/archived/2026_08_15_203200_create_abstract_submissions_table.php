<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abstract_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('random_id')->nullable();
            $table->string('printno')->nullable(); // e.g. TOS082612
            $table->string('email_officer')->nullable();
            $table->string('postgraduate')->nullable();
            $table->text('abstracttitle');
            $table->string('mnnumber')->nullable();
            $table->string('TOS_Membership_Number')->nullable();
            $table->string('papersession')->nullable();
            $table->string('grand_rounds')->nullable();
            $table->string('poster_session')->nullable();
            $table->string('residents_only')->nullable();
            $table->string('video_session')->nullable();
            $table->string('non_competitive')->nullable();
            $table->string('Instruction_Course')->nullable();
            $table->string('Skills_transfer_course')->nullable();
            $table->string('Chief_Author');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('dob')->nullable();
            $table->string('age')->nullable();
            $table->string('co_authors_name')->nullable();
            $table->string('membership_number')->nullable();
            $table->string('co_authors_name1')->nullable();
            $table->string('membership_number1')->nullable();
            $table->string('co_authors_name2')->nullable();
            $table->string('membership_number2')->nullable();
            $table->string('co_authors_name3')->nullable();
            $table->string('membership_number3')->nullable();
            $table->string('co_authors_name4')->nullable();
            $table->string('membership_number4')->nullable();
            $table->string('co_authors_name5')->nullable();
            $table->string('membership_number5')->nullable();
            $table->text('description')->nullable();
            $table->string('pgCollegeName')->nullable();
            $table->string('pgyear')->nullable();
            $table->string('sessionlink')->nullable();
            $table->string('curr_date')->nullable();
            $table->string('abstractfor')->nullable();
            $table->string('councilno')->nullable();
            $table->integer('status')->default(0); // 0: pending, 1: approved, -1: rejected
            $table->string('approveddate')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abstract_submissions');
    }
};
