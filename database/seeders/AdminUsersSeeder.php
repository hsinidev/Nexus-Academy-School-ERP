<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Team;
use Illuminate\Support\Facades\Hash;

class AdminUsersSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Super Developer',
                'email' => 'super@nexus.edu',
                'password' => 'password123',
                'role' => 'Super Developer Admin'
            ],
            [
                'name' => 'General Admin',
                'email' => 'general@nexus.edu',
                'password' => 'password123',
                'role' => 'General School Admin'
            ],
            [
                'name' => 'Director',
                'email' => 'director@nexus.edu',
                'password' => 'password123',
                'role' => 'Director Admin'
            ],
            [
                'name' => 'Teacher Lead',
                'email' => 'teacher@nexus.edu',
                'password' => 'password123',
                'role' => 'Teachers Admin'
            ],
            [
                'name' => 'Parent Guardian',
                'email' => 'parent@nexus.edu',
                'password' => 'password123',
                'role' => 'Parent Admin'
            ],
            [
                'name' => 'Student Learner',
                'email' => 'student@nexus.edu',
                'password' => 'password123',
                'role' => 'Student Admin'
            ]
        ];

        foreach ($admins as $adminData) {
            $user = User::firstOrCreate(
                ['email' => $adminData['email']],
                [
                    'name' => $adminData['name'],
                    'password' => Hash::make($adminData['password']),
                ]
            );

            /*
            // Jetstream requires a team
            if (!$user->currentTeam) {
                $team = Team::forceCreate([
                    'user_id' => $user->id,
                    'name' => explode(' ', $user->name, 2)[0]."'s Team",
                    'personal_team' => true,
                ]);
                $user->current_team_id = $team->id;
                $user->save();
            }
            */

            if (!$user->hasRole($adminData['role'])) {
                $user->assignRole($adminData['role']);
            }
        }
    }
}
