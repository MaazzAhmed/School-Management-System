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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('book_name');
            $table->decimal('individual_cost');
            $table->unsignedBigInteger('subject_id');
            $table->string('author');
            $table->string('publisher');
            $table->unsignedBigInteger('rach_no');
            $table->unsignedBigInteger('edition');
            $table->unsignedBigInteger('copies');
            $table->unsignedBigInteger('total');
            $table->date('created_on');
            $table->foreign('subject_id')->references('id')->on('subjects');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};


