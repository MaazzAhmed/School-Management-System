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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id'); // Add 'role_id' here
            $table->unsignedBigInteger('school_id'); // Add 'school_id' here
            $table->string('employee_name');
            $table->string('mail_id')->unique();
            $table->string('qualification');
            $table->string('contact_no');
            $table->string('type');
            $table->date('joining_date');
            $table->date('dob');
            $table->string('gender');
            $table->text('address');
            $table->integer('experience');
            $table->string('image_upload'); // Store the file name of the image
            $table->string('resume_upload'); // Store the file name of the resume
            $table->timestamps();
            $table->foreign('role_id')->references('id')->on('roles');
            $table->foreign('school_id')->references('id')->on('schools');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
