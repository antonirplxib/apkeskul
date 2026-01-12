<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\User;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all non-admin users
        $users = User::where('role', '!=', 'admin')->get();

        $activities = [
            'Basket',
            'Voli',
            'Futsal',
            'Badminton',
            'Pramuka',
            'Musik',
            'Tari',
            'Seni Rupa',
            'Robotika',
            'Debat Bahasa Indonesia',
        ];

        foreach ($users as $user) {
            // Create 3-5 random grades for each user
            $activityCount = rand(3, 5);
            $selectedActivities = array_random($activities, $activityCount);

            foreach ($selectedActivities as $activity) {
                Grade::create([
                    'user_id' => $user->id,
                    'activity_name' => $activity,
                    'value' => rand(65, 100),
                    'notes' => $this->getRandomNote(),
                    'graded_by' => User::where('role', 'admin')->first()->id ?? 1,
                    'graded_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }

    private function getRandomNote()
    {
        $notes = [
            'Peserta sangat aktif dan disiplin',
            'Perlu meningkatkan konsentrasi',
            'Kerja sama tim yang baik',
            'Teknik masih perlu diperbaiki',
            'Progres yang signifikan',
            'Konsisten dalam setiap latihan',
            'Perlu lebih banyak latihan',
            'Menunjukkan bakat yang bagus',
            'Fokus dan dedikasi tinggi',
            'Sikap positif dan antusias',
        ];

        return $notes[array_rand($notes)];
    }
}
