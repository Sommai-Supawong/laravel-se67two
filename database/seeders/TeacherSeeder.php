<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Teacher::create([
            'name_th' => 'ดร.สมชาย ใจดี',
            'name_en' => 'Dr. Somchai Jaidee',
            'position_th' => 'หัวหน้าสาขาวิชาวิศวกรรมซอฟต์แวร์',
            'position_en' => 'Head of Software Engineering Department',
            'bio_th' => 'เชี่ยวชาญด้านการพัฒนาเว็บแอปพลิเคชันและระบบฐานข้อมูล',
            'bio_en' => 'Expert in web application development and database systems',
            'order' => 1,
            'is_active' => true,
        ]);

        Teacher::create([
            'name_th' => 'ผศ.สุรชัย พัฒน์วิทยา',
            'name_en' => 'Asst. Prof. Surachai Pattanawichien',
            'position_th' => 'อาจารย์ประจำสาขา',
            'position_en' => 'Faculty Member',
            'bio_th' => 'เชี่ยวชาญด้านปัญญาประดิษฐ์และการเรียนรู้ของเครื่อง',
            'bio_en' => 'Expert in artificial intelligence and machine learning',
            'order' => 2,
            'is_active' => true,
        ]);

        Teacher::create([
            'name_th' => 'อ.นรินทร์ ศิลป์จิตร',
            'name_en' => 'Lect. Narin Silpchit',
            'position_th' => 'อาจารย์ประจำสาขา',
            'position_en' => 'Faculty Member',
            'bio_th' => 'เชี่ยวชาญด้านการพัฒนาแอปพลิเคชันมือถือและอินเทอร์เฟซผู้ใช้',
            'bio_en' => 'Expert in mobile application development and user interface',
            'order' => 3,
            'is_active' => true,
        ]);
    }
}