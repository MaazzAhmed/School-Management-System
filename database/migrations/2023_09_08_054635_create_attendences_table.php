<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('attendences', function (Blueprint $table) {
              $table->id();
            $table->unsignedBigInteger('class_id');
            $table->json('attendance_data'); // JSON data column
            $table->timestamps();

            $table->foreign('class_id')->references('id')->on('classes');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('attendences');
    }
};
