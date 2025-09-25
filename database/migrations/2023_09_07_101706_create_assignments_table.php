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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('subject_id'); 
            $table->unsignedBigInteger('faculty_id'); 
            $table->unsignedBigInteger('school_id'); 
            $table->unsignedBigInteger('class_id'); 
            $table->date('start_date');
            $table->date('end_date');
            $table->string('file_upload'); 
            $table->foreign('subject_id')->references('id')->on('subjects');
            $table->foreign('faculty_id')->references('id')->on('faculties');
            $table->foreign('school_id')->references('id')->on('schools');
            $table->foreign('class_id')->references('id')->on('classes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
