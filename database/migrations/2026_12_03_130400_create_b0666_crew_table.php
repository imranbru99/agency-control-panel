<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0666_crew', function (Blueprint $table) {
            $table->id();
            $table->string('role_title');
            $table->string('shift_name');
            $table->string('skill_name');
            $table->date('review_on')->nullable();
            $table->text('crew_note')->nullable();
            $table->string('emergency_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0666_crew');
    }
};
