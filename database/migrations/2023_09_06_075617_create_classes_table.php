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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id'); // Add 'school_id' here
            $table->string('class_name');
            $table->text('description')->nullable();
            $table->timestamp('created_on')->useCurrent(); // Automatically set the current timestamp
            $table->foreign('school_id')->references('id')->on('schools');
            $table->timestamps(); // This creates 'created_at' and 'updated_at' columns

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
