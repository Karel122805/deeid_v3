<?php

use App\Http\Controllers\Admin\AnswerController;
use App\Http\Controllers\Admin\AdvanceController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\FileController;
use App\Http\Controllers\Admin\ForumController;
use App\Http\Controllers\Admin\GoalController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\ObjectiveController;
use App\Http\Controllers\Admin\PreRegisterController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ForumInteractionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PrivateConversationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPreRegisterController;
use App\Http\Controllers\Student\AdvanceController as StudentAdvanceController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\ForumController as StudentForumController;
use App\Http\Controllers\Student\LessonController as StudentLessonController;
use App\Http\Controllers\Student\QuestionController as StudentQuestionController;
use App\Http\Controllers\Student\ResultController as StudentResultController;
use App\Http\Controllers\Teacher\AdvanceController as TeacherAdvanceController;
use App\Http\Controllers\Teacher\AnswerController as TeacherAnswerController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\ForumController as TeacherForumController;
use App\Http\Controllers\Teacher\LessonController as TeacherLessonController;
use App\Http\Controllers\Teacher\QuestionController as TeacherQuestionController;
use App\Http\Controllers\Teacher\ResultController as TeacherResultController;
use App\Http\Controllers\Teacher\StudentController as TeacherStudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/
Route::get('/me-interesa', [PublicPreRegisterController::class, 'create'])
    ->name('public.pre-register.create');

Route::post('/me-interesa', [PublicPreRegisterController::class, 'store'])
    ->name('public.pre-register.store');

/*
|--------------------------------------------------------------------------
| Dashboard general
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isTeacher()) {
        return redirect()->route('teacher.dashboard');
    }

    if ($user->isStudent()) {
        return redirect()->route('student.dashboard');
    }

    abort(403, 'Tu usuario todavía no tiene un rol asignado.');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Administrador
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::patch('/pre-registers/{preRegister}/accept', [PreRegisterController::class, 'accept'])
            ->name('pre-registers.accept');

        Route::patch('/pre-registers/{preRegister}/reject', [PreRegisterController::class, 'reject'])
            ->name('pre-registers.reject');

        Route::resource('pre-registers', PreRegisterController::class);
        Route::resource('users', UserController::class);
        Route::resource('courses', CourseController::class);
        Route::resource('courses.goals', GoalController::class);
        Route::resource('courses.objectives', ObjectiveController::class);
        Route::resource('courses.lessons', LessonController::class);
        Route::resource('lessons.questions', QuestionController::class);
        Route::resource('questions.answers', AnswerController::class);

        Route::resource('results', ResultController::class)->only([
            'index',
            'show',
            'destroy',
        ]);

        Route::resource('advances', AdvanceController::class)->only([
            'index',
            'show',
            'destroy',
        ]);

        Route::resource('forums', ForumController::class)->only([
            'index',
            'show',
            'destroy',
        ]);

        Route::delete('/forum-comments/{comment}', [ForumController::class, 'destroyComment'])
            ->name('forum-comments.destroy');

        Route::get('files/{file}/download', [FileController::class, 'download'])
            ->name('files.download');

        Route::resource('files', FileController::class)->only([
            'index',
            'create',
            'store',
            'show',
            'destroy',
        ]);
    });

/*
|--------------------------------------------------------------------------
| Profesor
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('teacher.dashboard');
        })->name('dashboard');

        Route::resource('courses', TeacherCourseController::class)->only([
            'index',
            'show',
        ]);

        Route::resource('courses.lessons', TeacherLessonController::class)->only([
            'index',
            'show',
        ]);

        Route::resource('courses.lessons.questions', TeacherQuestionController::class);
        Route::resource('courses.lessons.questions.answers', TeacherAnswerController::class);

        Route::resource('results', TeacherResultController::class)->only([
            'index',
            'show',
        ]);

        Route::resource('advances', TeacherAdvanceController::class)->only([
            'index',
            'show',
        ]);

        Route::resource('students', TeacherStudentController::class)->only([
            'index',
            'show',
        ]);

        Route::resource('forums', TeacherForumController::class)->only([
            'index',
            'show',
            'destroy',
        ]);

        Route::get('courses/{course}/forums/create', [TeacherForumController::class, 'create'])
            ->name('courses.forums.create');

        Route::post('courses/{course}/forums', [TeacherForumController::class, 'store'])
            ->name('courses.forums.store');
    });

/*
|--------------------------------------------------------------------------
| Estudiante
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('student.dashboard');
        })->name('dashboard');

        Route::get('/my-courses', [StudentCourseController::class, 'myCourses'])
            ->name('courses.my');

        Route::post('/courses/{course}/enroll', [StudentCourseController::class, 'enroll'])
            ->name('courses.enroll');

        Route::resource('courses', StudentCourseController::class)->only([
            'index',
            'show',
        ]);

        Route::resource('courses.lessons', StudentLessonController::class)->only([
            'index',
            'show',
        ]);

        Route::get('/courses/{course}/lessons/{lesson}/questions/{question}', [StudentQuestionController::class, 'show'])
            ->name('courses.lessons.questions.show');

        Route::post('/courses/{course}/lessons/{lesson}/questions/{question}/answer', [StudentQuestionController::class, 'answer'])
            ->name('courses.lessons.questions.answer');

        Route::resource('results', StudentResultController::class)->only([
            'index',
            'show',
        ]);

        Route::resource('advances', StudentAdvanceController::class)->only([
            'index',
            'show',
        ]);

        Route::get('/forums', [StudentForumController::class, 'index'])
            ->name('forums.index');

        Route::get('/courses/{course}/forums', [StudentForumController::class, 'courseForums'])
            ->name('courses.forums.index');

        Route::get('/forums/{forum}', [StudentForumController::class, 'show'])
            ->name('forums.show');
    });

/*
|--------------------------------------------------------------------------
| Mensajes privados, notificaciones, comentarios, respuestas y reacciones
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/messages', [PrivateConversationController::class, 'index'])
        ->name('messages.index');

    Route::get('/messages/create', [PrivateConversationController::class, 'create'])
        ->name('messages.create');

    Route::post('/messages', [PrivateConversationController::class, 'store'])
        ->name('messages.store');

    Route::get('/messages/blocked/list', [PrivateConversationController::class, 'blocked'])
        ->name('messages.blocked');

    Route::delete('/messages/blocked/{user}', [PrivateConversationController::class, 'unblock'])
        ->name('messages.unblock');

    Route::get('/messages/{message}', [PrivateConversationController::class, 'show'])
        ->name('messages.show');

    Route::post('/messages/{message}/reply', [PrivateConversationController::class, 'reply'])
        ->name('messages.reply');

    Route::patch('/messages/{message}/accept', [PrivateConversationController::class, 'accept'])
        ->name('messages.accept');

    Route::patch('/messages/{message}/reject', [PrivateConversationController::class, 'reject'])
        ->name('messages.reject');

    Route::patch('/messages/{message}/block', [PrivateConversationController::class, 'block'])
        ->name('messages.block');

    Route::delete('/messages/{message}/clear', [PrivateConversationController::class, 'clearConversation'])
        ->name('messages.clear');

    Route::delete('/messages/{message}/selected-messages', [PrivateConversationController::class, 'destroySelectedMessages'])
        ->name('messages.selected-messages.destroy');

    Route::patch('/private-messages/{privateMessage}', [PrivateConversationController::class, 'updateMessage'])
        ->name('private-messages.update');

    Route::delete('/private-messages/{privateMessage}', [PrivateConversationController::class, 'destroyMessage'])
        ->name('private-messages.destroy');

    Route::post('/private-messages/{privateMessage}/react', [PrivateConversationController::class, 'react'])
        ->name('private-messages.react');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::post('/notifications/bulk-read', [NotificationController::class, 'bulkMarkAsRead'])
        ->name('notifications.bulk-read');

    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');

    Route::post('/notifications/bulk-delete', [NotificationController::class, 'bulkDestroy'])
        ->name('notifications.bulk-delete');

    Route::delete('/notifications', [NotificationController::class, 'destroyAll'])
        ->name('notifications.destroy-all');

    Route::post('/forums/{forum}/comments', [ForumInteractionController::class, 'storeComment'])
        ->name('forums.comments.store');

    Route::patch('/forum-comments/{comment}', [ForumInteractionController::class, 'updateComment'])
        ->name('forum-comments.update');

    Route::delete('/forum-comments/{comment}', [ForumInteractionController::class, 'destroyComment'])
        ->name('forum-comments.destroy');

    Route::post('/forum-comments/{comment}/react', [ForumInteractionController::class, 'react'])
        ->name('forum-comments.react');
});

/*
|--------------------------------------------------------------------------
| Perfil
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';