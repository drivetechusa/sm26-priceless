<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tpttests', function (Blueprint $table) {
            $table->increments('id');
            $table->dateTime('date');
            $table->string('test_type', 20);
            $table->string('route', 20);
            $table->string('so_id', 20)->nullable();
            $table->string('test_id', 20)->nullable();
            $table->string('status', 25);
            $table->boolean('walk_in')->default(false);
            $table->boolean('substitute')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->integer('student_id');
            $table->boolean('complete')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tpttests');
    }
};
