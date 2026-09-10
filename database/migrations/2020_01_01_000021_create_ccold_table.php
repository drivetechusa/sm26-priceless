<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ccold', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('student_id');
            $table->string('note');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ccold');
    }
};
