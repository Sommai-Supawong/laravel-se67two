<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Activity::create([
            'title_th' => 'โครงการพัฒนาซอฟต์แวร์เพื่อสังคม',
            'title_en' => 'Software Development for Society Project',
            'description_th' => 'นักศึกษาชั้นปีที่ 3 ได้ร่วมพัฒนาซอฟต์แวร์เพื่อช่วยเหลือชุมชนในพื้นที่ห่างไกล',
            'description_en' => 'Year 3 students participated in developing software to help remote communities',
            'activity_date' => '2025-03-15',
            'order' => 1,
            'is_active' => true,
        ]);

        Activity::create([
            'title_th' => 'การแข่งขันพัฒนาเว็บแอปพลิเคชันระดับมหาวิทยาลัย',
            'title_en' => 'University-Level Web Application Development Competition',
            'description_th' => 'ทีมนักศึกษาได้รับรางวัลชนะเลิศในการแข่งขันพัฒนาเว็บแอปพลิเคชัน',
            'description_en' => 'Student team won first prize in the web application development competition',
            'activity_date' => '2025-05-20',
            'order' => 2,
            'is_active' => true,
        ]);

        Activity::create([
            'title_th' => 'เวิร์กช็อปพัฒนาแอปพลิเคชันมือถือ',
            'title_en' => 'Mobile Application Development Workshop',
            'description_th' => 'นักศึกษาได้เข้าร่วมเวิร์กช็อปพัฒนาแอปพลิเคชันมือถือกับวิทยากรจากบริษัทเทคโนโลยีชั้นนำ',
            'description_en' => 'Students participated in a mobile app development workshop with industry experts',
            'activity_date' => '2025-07-10',
            'order' => 3,
            'is_active' => true,
        ]);
    }
}