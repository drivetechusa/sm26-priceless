<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->string('name', 70)->nullable();
            $table->string('description')->nullable();
            $table->dateTime('createdat');
            $table->dateTime('updatedat');
            $table->boolean('archived');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zones');
    }
};
