<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topups', function (Blueprint $table) {
            $table->unsignedBigInteger('total_price')->nullable();
        });

        Schema::table('jokis', function (Blueprint $table) {
            $table->unsignedBigInteger('price')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('topups', function (Blueprint $table) {
            $table->dropColumn('total_price');
        });

        Schema::table('jokis', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};
