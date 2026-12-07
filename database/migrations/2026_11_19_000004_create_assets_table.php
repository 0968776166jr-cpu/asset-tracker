<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // المسؤول عن الأصل

            $table->string('name');
            $table->string('category'); // vehicles, electronics, furniture, medical
            $table->string('serial_number')->unique();
            $table->string('qr_code')->nullable()->unique();

            // الاقتناء
            $table->string('acquisition_type'); // purchase, in_kind_donation, grant
            $table->date('acquisition_date');
            $table->decimal('cost', 14, 2); // التكلفة أو القيمة العادلة عند التبرع

            // الإهلاك
            $table->unsignedSmallInteger('useful_life_years');
            $table->decimal('residual_value', 14, 2)->default(0);
            $table->string('depreciation_method')->default('straight_line');
            $table->decimal('accumulated_depreciation', 14, 2)->default(0);
            $table->decimal('book_value', 14, 2)->default(0);

            // قيود المانح (إضافة مقترحة من الفصل الثاني)
            $table->string('donor_name')->nullable();
            $table->string('restriction_status')->default('unrestricted'); // unrestricted, restricted
            $table->string('restriction_type')->nullable(); // temporary, permanent
            $table->date('restriction_end_date')->nullable();
            $table->text('restriction_notes')->nullable();

            $table->date('warranty_end_date')->nullable();
            $table->string('status')->default('new'); // new, in_use, under_maintenance, damaged, disposed
            $table->text('description')->nullable();
            $table->string('image')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
