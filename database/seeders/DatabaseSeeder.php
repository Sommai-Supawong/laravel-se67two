<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\ProgramSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Skip creating the test user if it already exists
        // User::factory(10)->create();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // create admin user
        $this->call(AdminUserSeeder::class);
        $this->call(ProgramSeeder::class);
        
        // Seed additional data
        $this->call(CareerSeeder::class);
        $this->call(TeacherSeeder::class);
        $this->call(LabSeeder::class);
        $this->call(ActivitySeeder::class);
        $this->call(TeacherWorkSeeder::class);
        $this->call(StudentWorkSeeder::class);
        $this->call(AlumniSeeder::class);
        $this->call(VideoSeeder::class);
        $this->call(FooterSeeder::class);
    }
}
