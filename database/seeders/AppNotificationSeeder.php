<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class AppNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@deei.test')->first();
        $teacher = User::where('email', 'profesor@deei.test')->first();
        $student = User::where('email', 'estudiante@deei.test')->first();
        $course = Course::where('status', 'published')->first();

        if ($admin && $student) {
            AppNotification::updateOrCreate(
                [
                    'user_id' => $admin->id,
                    'type' => 'pre_register',
                    'title' => 'Nueva solicitud de acceso',
                ],
                [
                    'actor_id' => $student->id,
                    'message' => 'Hay una solicitud de acceso de prueba pendiente de revisión.',
                    'url' => '/admin/pre-registers',
                    'read_at' => null,
                ]
            );
        }

        if ($teacher && $student && $course) {
            AppNotification::updateOrCreate(
                [
                    'user_id' => $teacher->id,
                    'actor_id' => $student->id,
                    'type' => 'course_enrollment',
                    'title' => 'Nuevo estudiante inscrito',
                ],
                [
                    'message' => 'Un estudiante se inscribió al curso ' . $course->name . '.',
                    'url' => '/teacher/courses/' . $course->id,
                    'read_at' => null,
                ]
            );
        }

        if ($student && $teacher && $course) {
            AppNotification::updateOrCreate(
                [
                    'user_id' => $student->id,
                    'actor_id' => $teacher->id,
                    'type' => 'forum_created',
                    'title' => 'Nuevo foro disponible',
                ],
                [
                    'message' => 'El profesor publicó un foro nuevo en el curso ' . $course->name . '.',
                    'url' => '/student/forums',
                    'read_at' => now()->subHours(2),
                ]
            );
        }
    }
}
