<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->unique(['user_id', 'product_id']);
            $table->dropUnique('product_id');
        });
    }


    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->unique('user_id', 'product_id');
            $table->dropUnique(['user_id', 'product_id']);
        }); 
    }
};