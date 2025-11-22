<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Skill;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Jalankan SkillSeeder dulu
        $this->call(SkillSeeder::class);

        // 2. Buat 1 user Khusus untuk Anda login (Admin/User Utama)
        $myUser = User::factory()->create([
            'name' => 'Admin Mahasiswa',
            'nim' => 'H071241000',
            'email' => 'admin@unhas.ac.id',
            'wa_number' => '6281234567890',
        ]);

        // 3. Buat 20 User Dummy lainnya
        $users = User::factory(20)->create();

        // 4. Acak Skill untuk setiap User
        $skills = Skill::all();

        // Loop user dummy tadi
        foreach ($users as $user) {
            // Ambil 1 sampai 3 skill secara acak
            $randomSkills = $skills->random(rand(1, 3))->pluck('id');
            // Attach ke tabel pivot
            $user->skills()->attach($randomSkills);
        }

        // Attach skill ke user utama juga
        $myUser->skills()->attach([1, 2]); // Kasih skill Laravel & UI/UX
    }
}