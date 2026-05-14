<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CourseSeeder::class,
            GoalSeeder::class,
            ObjectiveSeeder::class,
            LessonSeeder::class,
            QuestionSeeder::class,
            AnswerSeeder::class,
            EnrollmentSeeder::class,
            ResultSeeder::class,
            AdvanceSeeder::class,
            ReviewSeeder::class,
            FileSeeder::class,
            ForumSeeder::class,
            PreRegisterSeeder::class,
            AppNotificationSeeder::class,
        ]);
    }
}
