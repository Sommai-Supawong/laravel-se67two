<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Footer;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Footer::create([
            'program_description_th' => 'ผลิตบัณฑิตที่มีคุณภาพด้านวิศวกรรมซอฟต์แวร์ เพื่อตอบสนองความต้องการของอุตสาหกรรมเทคโนโลยีสารสนเทศ',
            'program_description_en' => 'To produce quality graduates in software engineering to meet the needs of the information technology industry.',
            'contact_address_th' => 'ที่อยู่: มหาวิทยาลัยราชภัฏนครปฐม',
            'contact_address_en' => 'Address: Nakhon Pathom Rajabhat University',
            'contact_phone' => '034-123456',
            'contact_email' => 'info@software.eng',
            'background_color' => '#2c3e50', // Dark blue-gray
            'text_color' => '#ffffff', // White
            'social_links' => json_encode([
                ['name' => 'Facebook', 'url' => '#', 'icon' => 'fab fa-facebook-f'],
                ['name' => 'Twitter', 'url' => '#', 'icon' => 'fab fa-twitter'],
                ['name' => 'YouTube', 'url' => '#', 'icon' => 'fab fa-youtube'],
                ['name' => 'Instagram', 'url' => '#', 'icon' => 'fab fa-instagram']
            ]),
            'quick_links' => json_encode([
                ['name_th' => 'หน้าแรก', 'name_en' => 'Home', 'url' => '#'],
                ['name_th' => 'ข่าวสาร', 'name_en' => 'News', 'url' => '#'],
                ['name_th' => 'กิจกรรม', 'name_en' => 'Activities', 'url' => '#'],
                ['name_th' => 'ติดต่อเรา', 'name_en' => 'Contact Us', 'url' => '#']
            ]),
            'statistics' => json_encode([
                ['label_th' => '就业率', 'label_en' => 'Employment Rate', 'value' => '95%'],
                ['label_th' => 'อาจารย์', 'label_en' => 'Teachers', 'value' => '20+'],
                ['label_th' => 'นักศึกษา', 'label_en' => 'Students', 'value' => '500+'],
                ['label_th' => 'ห้องปฏิบัติการ', 'label_en' => 'Laboratories', 'value' => '10+']
            ]),
            'copyright_th' => '&copy; 2025 หลักสูตรวิศวกรรมซอฟต์แวร์ มหาวิทยาลัยราชภัฏนครปฐม. สงวนลิขสิทธิ์.',
            'copyright_en' => '&copy; 2025 Software Engineering Program, Nakhon Pathom Rajabhat University. All rights reserved.',
        ]);
    }
}
