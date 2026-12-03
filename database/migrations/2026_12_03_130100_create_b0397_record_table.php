<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0397_record', function (Blueprint $table) {
            $table->id();
            $table->string('member_code');
            $table->unsignedInteger('points_balance')->default(0);
            $table->date('joined_on')->nullable();
            $table->boolean('reward_ready')->default(false);
            $table->dateTime('window_end')->nullable();
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0397_record');
    }
};
