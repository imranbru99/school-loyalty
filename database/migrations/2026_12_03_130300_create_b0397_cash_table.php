<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0397_cash', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code');
            $table->date('chase_on')->nullable();
            $table->boolean('receipt_sent')->default(false);
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->date('due_on')->nullable();
            $table->string('method_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0397_cash');
    }
};
