<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0666_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->date('follow_up_on')->nullable();
            $table->string('severity');
            $table->string('witness_name');
            $table->text('diary_note')->nullable();
            $table->date('happened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0666_diary');
    }
};
