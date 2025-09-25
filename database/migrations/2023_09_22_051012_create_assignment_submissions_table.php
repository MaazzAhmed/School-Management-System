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
        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assign_id'); 
            $table->unsignedBigInteger('student_id'); 
            $table->date('submit_date');
            $table->string('file');
            $table->foreign('assign_id')->references('id')->on('assignments');
            $table->foreign('student_id')->references('id')->on('students');
            $table->timestamps();
        });
    }

  
    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
    }
};
