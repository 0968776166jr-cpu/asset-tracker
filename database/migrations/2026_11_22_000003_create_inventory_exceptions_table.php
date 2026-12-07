<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // الاستثناءات أثناء الجرد: أصل بدون ملصق، أو في فرع آخر، أو غير مسجل
        Schema::create('inventory_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_count_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asset_id')->nullable()->constrained()->nullOnDelete();
            $table->string('serial_number')->nullable();
            $table->string('kind'); // no_label, other_branch, unregistered
            $table->text('description')->nullable();
            $table->string('status')->default('open'); // open, resolved
            $table->text('resolution_note')->nullable();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_exceptions');
    }
};
