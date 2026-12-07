<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // إخفاء جرد من شاشة مستخدم معين (ما يحذف البيانات)
        Schema::create('inventory_count_hides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_count_id')->constrained()->cascadeOnDelete();
            $table->unique(['user_id', 'inventory_count_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_count_hides');
    }
};
