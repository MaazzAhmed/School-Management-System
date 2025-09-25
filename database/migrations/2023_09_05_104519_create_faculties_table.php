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
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id'); // Add 'role_id' here
            $table->unsignedBigInteger('school_id'); // Add 'school_id' here
            $table->string('faculty_name');
            $table->timestamp('created_on')->useCurrent();
            $table->string('mail_id')->unique();
            $table->string('gender');
            $table->integer('total_experience');
            $table->string('contact_no');
            $table->date('joining_date');
            $table->string('faculty_code');
            $table->date('dob');
            $table->text('address');
            $table->text('interest_area');
            $table->string('resume_upload');
            $table->string('faculty_image_upload'); 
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
        Schema::dropIfExists('faculties');
    }
};
