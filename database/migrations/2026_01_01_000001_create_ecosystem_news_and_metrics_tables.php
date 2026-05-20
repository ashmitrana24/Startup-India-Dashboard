<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ecosystem_news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('link')->unique();
            $table->dateTime('published_at');
            $table->string('source')->default('PIB India');
            $table->timestamps();
        });

        Schema::create('ecosystem_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->double('value');
            $table->string('label')->nullable();
            $table->string('source')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ecosystem_news');
        Schema::dropIfExists('ecosystem_metrics');
    }
};
