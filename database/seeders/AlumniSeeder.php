<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Alumni;

class AlumniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Alumni::create([
            'name_th' => 'นายประยุทธ์ จันทร์โอชา',
            'name_en' => 'Mr. Prayut Chan-o-cha',
            'position_th' => 'หัวหน้าโปรแกรมเมอร์',
            'position_en' => 'Lead Programmer',
            'company_th' => 'บริษัท เทคโนโลยีไทย จำกัด',
            'company_en' => 'Tech Thai Co., Ltd.',
            'role_th' => 'วิทยากรในกิจกรรมปฐมนิเทศนักศึกษาใหม่',
            'role_en' => 'Guest speaker at new student orientation',
            'order' => 1,
            'is_active' => true,
        ]);

        Alumni::create([
            'name_th' => 'นางสาวรัตนา ทองมณี',
            'name_en' => 'Miss. Rattana Thongmanee',
            'position_th' => 'ผู้จัดการผลิตภัณฑ์',
            'position_en' => 'Product Manager',
            'company_th' => 'บริษัท สตาร์ทอัพ เทคโนโลยี จำกัด',
            'company_en' => 'Startup Technology Co., Ltd.',
            'role_th' => 'ให้คำแนะนำในการพัฒนาหลักสูตร',
            'role_en' => 'Provided curriculum development advice',
            'order' => 2,
            'is_active' => true,
        ]);
    }
}