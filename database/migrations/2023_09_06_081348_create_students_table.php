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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id'); 
            $table->unsignedBigInteger('school_id'); 
            $table->unsignedBigInteger('class_id'); 
            $table->string('name');
            $table->date('dob');
            $table->string('application_no');
            $table->string('email')->unique();
            $table->string('contact_no');
            $table->string('father_name');
            $table->string('enrollment_no');
            $table->string('roll_no');
            $table->string('session');
            $table->string('gender');
            $table->string('image'); 
            $table->text('address');
            $table->timestamp('created_on')->useCurrent();
            $table->timestamps();
    
            $table->foreign('role_id')->references('id')->on('roles');
            $table->foreign('school_id')->references('id')->on('schools');
            $table->foreign('class_id')->references('id')->on('classes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
