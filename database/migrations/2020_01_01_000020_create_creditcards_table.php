<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creditcards', function (Blueprint $table) {
            $table->increments('id');
            $table->string('card_number')->unique();
            $table->integer('cardinformation_id');
            $table->integer('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creditcards');
    }
};
