<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            ['name' => 'Budi Santoso', 'nip' => 'T001', 'activity_name' => 'Pramuka', 'email' => 'budi@example.com', 'phone' => '081234567890', 'address' => 'Jalan Mawar 1'],
            ['name' => 'Siti Aminah', 'nip' => 'T002', 'activity_name' => 'Basket', 'email' => 'siti@example.com', 'phone' => '081298765432', 'address' => 'Jalan Melati 2'],
            ['name' => 'Agus Setiawan', 'nip' => 'T003', 'activity_name' => 'Teater', 'email' => 'agus@example.com', 'phone' => '081212121212', 'address' => 'Jalan Anggrek 3'],
        ];

        foreach ($teachers as $t) {
            Teacher::updateOrCreate(
                ['nip' => $t['nip']],
                $t
            );
        }
    }
}
