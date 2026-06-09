<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@lingua.test'],
            [
                'name' => 'Lingua Admin',
                'password' => Hash::make('password'),
            ]
        );

        $this->call([
            ProgramSeeder::class,
            PackageSeeder::class,
            InstructorSeeder::class,
            TestQuestionSeeder::class,
            TestimonialSeeder::class,
            BlogPostSeeder::class,
        ]);
    }
}
