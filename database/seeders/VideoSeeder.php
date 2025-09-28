<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Video;

class VideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Video::create([
            'title_th' => 'แนะนำหลักสูตรวิศวกรรมซอฟต์แวร์',
            'title_en' => 'Introduction to Software Engineering Program',
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description_th' => 'วิดีโอแนะนำหลักสูตรวิศวกรรมซอฟต์แวร์ สาขาวิชาวิศวกรรมซอฟต์แวร์',
            'description_en' => 'Introduction video to the Software Engineering program',
            'is_featured' => true,
            'order' => 1,
            'is_active' => true,
        ]);

        Video::create([
            'title_th' => 'กิจกรรมนักศึกษาปี 2024',
            'title_en' => 'Student Activities 2024',
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description_th' => 'กิจกรรมพิเศษสำหรับนักศึกษาในปีการศึกษา 2024',
            'description_en' => 'Special activities for students in the 2024 academic year',
            'is_featured' => false,
            'order' => 2,
            'is_active' => true,
        ]);
    }
}