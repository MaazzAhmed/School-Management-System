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
        Schema::create('time_tables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('faculty_id'); 
            $table->unsignedBigInteger('school_id'); 
            $table->unsignedBigInteger('class_id'); 
            $table->date('from_date');
            $table->date('to_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('day');
            $table->string('venue');    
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
        Schema::dropIfExists('time_tables');
    }
};
