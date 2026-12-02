<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shul_cards', function (Blueprint $table) {
            $table->id();
            $table->string('shul_name');
            $table->string('nusach');
            $table->string('city_name');
            $table->string('shabbat_minyan');
            $table->date('checked_on')->nullable();
            $table->boolean('visited')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shul_cards');
    }
};
