<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('randomid')->nullable();
            $table->string('Memberid')->unique();
            $table->string('FullName');
            $table->string('FatherName')->nullable();
            $table->string('DateofBirth')->nullable();
            $table->string('Gender')->nullable();
            $table->string('Email');
            $table->string('Mobile');
            $table->string('AlternateMobile')->nullable();
            $table->string('Photo')->nullable();
            $table->string('MbbsUniversity')->nullable();
            $table->string('MbbsCollege')->nullable();
            $table->string('MbbsYear')->nullable();
            $table->string('PgUniversity')->nullable();
            $table->string('PgCollege')->nullable();
            $table->string('PgYear')->nullable();
            $table->string('NativeDistrict')->nullable();
            $table->string('Pincode')->nullable();
            $table->text('PresentAddress')->nullable();
            $table->text('PermanentAddress')->nullable();
            $table->text('hobbies')->nullable();
            $table->text('profile')->nullable();
            $table->string('WantToView')->nullable();
            $table->string('Date')->nullable();
            $table->timestamps();
        });

        Schema::create('doctor_families', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('RegistrationID')->nullable();
            $table->string('Memberid');
            $table->string('Relation')->nullable();
            $table->string('Name')->nullable();
            $table->string('Qualification')->nullable();
            $table->string('Designation')->nullable();
            $table->timestamps();
        });

        Schema::create('doctor_professions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('regid')->nullable();
            $table->string('memberid');
            $table->string('sector')->nullable();
            $table->string('role')->nullable();
            $table->string('hospital')->nullable();
            $table->string('fromyear')->nullable();
            $table->string('toyear')->nullable();
            $table->timestamps();
        });

        Schema::create('doctor_publications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('regid')->nullable();
            $table->string('memberid');
            $table->text('publication')->nullable();
            $table->string('year')->nullable();
            $table->timestamps();
        });

        Schema::create('doctor_awards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('regid')->nullable();
            $table->string('memberid');
            $table->text('award')->nullable();
            $table->string('year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_awards');
        Schema::dropIfExists('doctor_publications');
        Schema::dropIfExists('doctor_professions');
        Schema::dropIfExists('doctor_families');
        Schema::dropIfExists('doctor_profiles');
    }
};
