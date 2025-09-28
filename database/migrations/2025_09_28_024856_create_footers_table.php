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
        Schema::create('footers', function (Blueprint $table) {
            $table->id();
            $table->text('program_description_th')->nullable(); // คำอธิบายหลักสูตรภาษาไทย
            $table->text('program_description_en')->nullable(); // คำอธิบายหลักสูตรภาษาอังกฤษ
            $table->string('contact_address_th')->nullable(); // ที่อยู่ภาษาไทย
            $table->string('contact_address_en')->nullable(); // ที่อยู่ภาษาอังกฤษ
            $table->string('contact_phone')->nullable(); // เบอร์โทรศัพท์
            $table->string('contact_email')->nullable(); // อีเมล
            $table->json('social_links')->nullable(); // ลิงก์โซเชียลมีเดีย
            $table->json('quick_links')->nullable(); // ลิงก์ด่วน
            $table->json('statistics')->nullable(); // สถิติ
            $table->text('copyright_th')->nullable(); // ข้อความลิขสิทธิ์ภาษาไทย
            $table->text('copyright_en')->nullable(); // ข้อความลิขสิทธิ์ภาษาอังกฤษ
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footers');
    }
};
