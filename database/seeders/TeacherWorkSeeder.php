<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TeacherWork;
use App\Models\Teacher;

class TeacherWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teacher = Teacher::first();
        
        if ($teacher) {
            TeacherWork::create([
                'teacher_id' => $teacher->id,
                'title_th' => 'บทความวิชาการเรื่องการพัฒนาเว็บด้วย Laravel',
                'title_en' => 'Academic Paper on Web Development with Laravel',
                'description_th' => 'ตีพิมพ์ในวารสารวิทยาศาสตร์และเทคโนโลยี ปี 2024',
                'description_en' => 'Published in Science and Technology Journal, 2024',
                'work_date' => '2024-11-15',
                'order' => 1,
                'is_active' => true,
            ]);

            TeacherWork::create([
                'teacher_id' => $teacher->id,
                'title_th' => 'วิทยากรอบรม Laravel สำหรับนักพัฒนา',
                'title_en' => 'Laravel Training Workshop for Developers',
                'description_th' => 'จัดอบรมให้กับบริษัทพัฒนาซอฟต์แวร์ในกรุงเทพฯ',
                'description_en' => 'Conducted training for software development companies in Bangkok',
                'work_date' => '2025-02-20',
                'order' => 2,
                'is_active' => true,
            ]);
        }
    }
}