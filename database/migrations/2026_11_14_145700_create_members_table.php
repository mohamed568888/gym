<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->unique();
            $table->string('barcode')->unique(); // باركود العضو لدخول البوابة
            $table->text('health_notes')->nullable(); // الحالة الصحية / الإصابات
            $table->string('emergency_contact')->nullable(); // رقم الطوارئ
            $table->string('status')->default('Active'); // Active / Inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
