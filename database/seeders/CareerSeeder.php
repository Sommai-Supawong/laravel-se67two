<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Career;

class CareerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Career::create([
            'title_th' => 'นักพัฒนาซอฟต์แวร์',
            'title_en' => 'Software Developer',
            'description_th' => 'พัฒนาและออกแบบซอฟต์แวร์สำหรับองค์กรต่างๆ',
            'description_en' => 'Develop and design software for various organizations',
            'order' => 1,
        ]);

        Career::create([
            'title_th' => 'นักวิเคราะห์ระบบ',
            'title_en' => 'System Analyst',
            'description_th' => 'วิเคราะห์และออกแบบระบบสารสนเทศเพื่อตอบสนองความต้องการขององค์กร',
            'description_en' => 'Analyze and design information systems to meet organizational needs',
            'order' => 2,
        ]);

        Career::create([
            'title_th' => 'นักประกันคุณภาพซอฟต์แวร์',
            'title_en' => 'Software Quality Assurance Engineer',
            'description_th' => 'ตรวจสอบและประกันคุณภาพของซอฟต์แวร์ที่พัฒนา',
            'description_en' => 'Test and ensure the quality of developed software',
            'order' => 3,
        ]);

        Career::create([
            'title_th' => 'ผู้จัดการโครงการซอฟต์แวร์',
            'title_en' => 'Software Project Manager',
            'description_th' => 'วางแผน จัดการ และควบคุมโครงการพัฒนาซอฟต์แวร์',
            'description_en' => 'Plan, manage, and control software development projects',
            'order' => 4,
        ]);
    }
}