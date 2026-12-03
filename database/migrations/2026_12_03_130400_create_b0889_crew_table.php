<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0889_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->boolean('active_crew')->default(false);
            $table->date('review_on')->nullable();
            $table->string('badge_code');
            $table->text('crew_note')->nullable();
            $table->string('emergency_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0889_crew');
    }
};
