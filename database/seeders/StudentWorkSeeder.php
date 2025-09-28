<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StudentWork;

class StudentWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StudentWork::create([
            'title_th' => 'ระบบจัดการห้องสมุดดิจิทัล',
            'title_en' => 'Digital Library Management System',
            'description_th' => 'โปรเจกต์จบของนักศึกษาชั้นปีที่ 4 สำหรับระบบจัดการห้องสมุดดิจิทัล',
            'description_en' => 'Final year project for digital library management system',
            'student_names' => 'นายสมชาย ใจดี, นางสาวสุนิสา ทองคำ',
            'presented_at' => 'การประชุมวิชาการระดับชาติ 2025',
            'year' => 2025,
            'order' => 1,
            'is_active' => true,
        ]);

        StudentWork::create([
            'title_th' => 'แอปพลิเคชันติดตามสุขภาพ',
            'title_en' => 'Health Tracking Application',
            'description_th' => 'แอปพลิเคชันมือถือสำหรับติดตามสุขภาพและกิจกรรมประจำวัน',
            'description_en' => 'Mobile application for tracking health and daily activities',
            'student_names' => 'นายสุรชัย พัฒน์วิทยา',
            'presented_at' => 'นิทรรศการเทคโนโลยี 2024',
            'year' => 2024,
            'order' => 2,
            'is_active' => true,
        ]);
    }
}