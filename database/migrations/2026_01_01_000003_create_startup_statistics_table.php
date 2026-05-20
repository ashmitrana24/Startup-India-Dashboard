<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_statistics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('state_id');
            $table->unsignedBigInteger('sector_id');
            $table->integer('year');
            $table->integer('startup_count');
            $table->double('funding_amount');
            $table->integer('jobs_created');
            $table->timestamps();

            $table->foreign('state_id')->references('id')->on('states')->onDelete('cascade');
            $table->foreign('sector_id')->references('id')->on('sectors')->onDelete('cascade');
            $table->unique(['state_id', 'sector_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_statistics');
    }
};
