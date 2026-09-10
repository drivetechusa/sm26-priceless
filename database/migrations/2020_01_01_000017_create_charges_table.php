<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charges', function (Blueprint $table) {
            $table->increments('id');
            $table->decimal('amount', 6, 2)->nullable();
            $table->string('reason')->nullable();
            $table->integer('employee_id')->nullable();
            $table->dateTime('entered')->nullable();
            $table->dateTime('last_update')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('student_id')->nullable()->index();
            $table->string('remarks')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charges');
    }
};
