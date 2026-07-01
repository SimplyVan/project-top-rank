<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('nim')->unique();

            $table->string('faculty');

            $table->string('study_program');

            $table->year('entry_year');

            $table->string('phone')->nullable();

            $table->string('photo')->nullable();

            $table->text('bio')->nullable();

            $table->string('linkedin')->nullable();

            $table->string('github')->nullable();

            $table->string('website')->nullable();

            $table->integer('xp')->default(0);

            $table->integer('level')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};  