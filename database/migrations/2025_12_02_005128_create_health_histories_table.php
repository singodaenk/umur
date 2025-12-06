<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('health_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('disease_name');
            $table->integer('age_when_diagnosed');
            $table->enum('severity', ['low', 'medium', 'high']);
            $table->boolean('is_chronic')->default(false);
            $table->text('treatment')->nullable();
            $table->integer('recovery_duration_months')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('health_histories');
    }
};