<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lab;

class LabSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lab::create([
            'name_th' => 'ห้องปฏิบัติการพัฒนาซอฟต์แวร์',
            'name_en' => 'Software Development Lab',
            'building_th' => 'อาคารวิทยบริการ ชั้น 3',
            'building_en' => 'Academic Service Building, 3rd Floor',
            'description_th' => 'ห้องปฏิบัติการสำหรับการพัฒนาซอฟต์แวร์ทุกประเภท',
            'description_en' => 'Laboratory for developing all types of software',
            'order' => 1,
            'is_active' => true,
        ]);

        Lab::create([
            'name_th' => 'ห้องปฏิบัติการระบบเครือข่าย',
            'name_en' => 'Network Systems Lab',
            'building_th' => 'อาคารวิทยบริการ ชั้น 2',
            'building_en' => 'Academic Service Building, 2nd Floor',
            'description_th' => 'ห้องปฏิบัติการสำหรับการเรียนรู้เกี่ยวกับระบบเครือข่ายและเซิร์ฟเวอร์',
            'description_en' => 'Laboratory for learning about network systems and servers',
            'order' => 2,
            'is_active' => true,
        ]);

        Lab::create([
            'name_th' => 'ห้องปฏิบัติการฐานข้อมูล',
            'name_en' => 'Database Lab',
            'building_th' => 'อาคารวิทยบริการ ชั้น 2',
            'building_en' => 'Academic Service Building, 2nd Floor',
            'description_th' => 'ห้องปฏิบัติการสำหรับการเรียนรู้และพัฒนาระบบฐานข้อมูล',
            'description_en' => 'Laboratory for learning and developing database systems',
            'order' => 3,
            'is_active' => true,
        ]);
    }
}