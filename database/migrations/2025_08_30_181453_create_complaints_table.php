<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('citizen_id'); // صاحب الشكوى
            $table->text('description');              // وصف الشكوى
            $table->enum('status', [
                'submitted', 'in_police', 'in_prosecutor', 'in_court', 'closed'
            ])->default('submitted');                 // حالة الشكوى
            $table->text('police_notes')->nullable();      // ملاحظات الشرطة
            $table->text('prosecutor_notes')->nullable();  // ملاحظات النيابة
            $table->text('court_decision')->nullable();    // قرار المحكمة
            $table->timestamps();

            // العلاقة مع جدول users
            $table->foreign('citizen_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
