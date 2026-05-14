<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Forum;
use App\Models\ForumComment;
use App\Models\ForumCommentReaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ForumSeeder extends Seeder
{
    public function run(): void
    {
        $teacherUser = User::where('email', 'profesor@deei.test')->first();
        $studentUser = User::where('email', 'estudiante@deei.test')->first();
        $studentUser2 = User::where('email', 'estudiante2@deei.test')->first();

        foreach (Course::where('status', 'published')->with('lessons')->get() as $course) {
            $forum = Forum::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'lesson_id' => null,
                    'slug' => Str::slug('foro-general-' . $course->slug),
                ],
                [
                    'user_id' => $teacherUser?->id,
                    'title' => 'Foro general de ' . $course->name,
                    'content' => 'Comparte dudas, opiniones y avances relacionados con este curso.',
                    'priority' => 1,
                    'active' => true,
                ]
            );

            $mainComment = ForumComment::updateOrCreate(
                [
                    'forum_id' => $forum->id,
                    'user_id' => $studentUser?->id,
                    'parent_id' => null,
                    'content' => 'Me parece útil este curso porque ayuda a organizar mejor los temas.',
                ],
                [
                    'active' => true,
                ]
            );

            ForumComment::updateOrCreate(
                [
                    'forum_id' => $forum->id,
                    'user_id' => $teacherUser?->id,
                    'parent_id' => $mainComment->id,
                    'content' => 'Excelente comentario. Recuerda revisar también las lecciones y responder las preguntas.',
                ],
                [
                    'active' => true,
                ]
            );

            if ($studentUser2) {
                ForumCommentReaction::updateOrCreate(
                    [
                        'forum_comment_id' => $mainComment->id,
                        'user_id' => $studentUser2->id,
                    ],
                    [
                        'reaction' => 'like',
                    ]
                );
            }

            foreach ($course->lessons->take(1) as $lesson) {
                Forum::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'lesson_id' => $lesson->id,
                        'slug' => Str::slug('foro-' . $course->slug . '-' . $lesson->slug),
                    ],
                    [
                        'user_id' => $teacherUser?->id,
                        'title' => 'Dudas sobre ' . $lesson->title,
                        'content' => 'Usa este espacio para comentar dudas específicas de la lección.',
                        'priority' => 2,
                        'active' => true,
                    ]
                );
            }
        }
    }
}
