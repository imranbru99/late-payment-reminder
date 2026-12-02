<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('late_pings', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no');
            $table->unsignedInteger('days_late')->default(0);
            $table->boolean('sent')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('late_pings');
    }
};
