<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('birth_date')->nullable();
            $table->integer('current_age')->nullable();
            $table->integer('predicted_age')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->enum('blood_type', ['A', 'B', 'AB', 'O'])->nullable();
            $table->boolean('smoker')->default(false);
            $table->integer('alcohol_consumption')->default(0); // glasses per week
            $table->integer('exercise_hours_per_week')->default(0);
            $table->enum('diet_quality', ['poor', 'average', 'good', 'excellent'])->default('average');
            $table->integer('family_longevity')->nullable(); // average age of death in family
            $table->text('health_notes')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'birth_date', 'current_age', 'predicted_age', 'gender',
                'blood_type', 'smoker', 'alcohol_consumption',
                'exercise_hours_per_week', 'diet_quality',
                'family_longevity', 'health_notes'
            ]);
        });
    }
};