<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteFormController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

// Pages (same design as the original Softec HTML template)
Route::view('/', 'pages.home')->name('home');
Route::get('/about', [TeamController::class, 'about'])->name('about');
Route::get('/service', [ServiceController::class, 'index'])->name('service');
Route::get('/service/{service:slug}', [ServiceController::class, 'show'])->name('service.show');
Route::get('/service-details', [ServiceController::class, 'first'])->name('service-details');
Route::get('/project', [ProjectController::class, 'index'])->name('project');
Route::get('/project/{project:slug}', [ProjectController::class, 'show'])->name('project.show');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/team', [TeamController::class, 'index'])->name('team');
Route::get('/team/{member:slug}', [TeamController::class, 'show'])->name('team.show');
Route::get('/team-details', [TeamController::class, 'first'])->name('team-details');
Route::view('/integrations', 'pages.integrations')->name('integrations');
Route::get('/career', [CareerController::class, 'index'])->name('career');
Route::get('/career/{job:slug}', [CareerController::class, 'show'])->name('career.show');
Route::get('/career-details', [CareerController::class, 'first'])->name('career-details');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
// Old template links
Route::get('/blog-list', fn (\Illuminate\Http\Request $r) => redirect()->route('blog', $r->query()))->name('blog-list');
Route::get('/blog-details', [BlogController::class, 'latest'])->name('blog-details');
Route::get('/blog-details-2', [BlogController::class, 'latest'])->name('blog-details-2');
Route::view('/contact', 'pages.contact')->name('contact');

// Forms
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/contact', [SiteFormController::class, 'contact'])->name('contact.store');
    Route::post('/newsletter', [SiteFormController::class, 'newsletter'])->name('newsletter.store');
    Route::post('/career-details/apply', [SiteFormController::class, 'career'])->name('career.apply');
    Route::post('/blog/comments', [SiteFormController::class, 'comment'])->name('comments.store');
});

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/sign-in', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/sign-in', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin panel
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('services', Admin\ServiceController::class)->except('show');
    Route::resource('team', Admin\TeamMemberController::class)->except('show');
    Route::post('posts/upload-image', [Admin\BlogPostController::class, 'uploadImage'])->name('posts.upload-image');
    Route::resource('posts', Admin\BlogPostController::class)->except('show');
    Route::resource('projects', Admin\ProjectController::class)->except('show');
    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::resource('jobs', Admin\JobOpeningController::class)->except('show');

    // Blog / service categories: /admin/categories/blog, /admin/categories/service
    Route::prefix('categories/{type}')->whereIn('type', ['blog', 'service'])->name('categories.')
        ->controller(Admin\CategoryController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('{category}/edit', 'edit')->name('edit');
            Route::put('{category}', 'update')->name('update');
            Route::delete('{category}', 'destroy')->name('destroy');
        });

    Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('applications', [Admin\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('applications/{application}', [Admin\ApplicationController::class, 'show'])->name('applications.show');
    Route::get('applications/{application}/cv', [Admin\ApplicationController::class, 'cv'])->name('applications.cv');
    Route::delete('applications/{application}', [Admin\ApplicationController::class, 'destroy'])->name('applications.destroy');

    Route::get('comments', [Admin\CommentController::class, 'index'])->name('comments.index');
    Route::patch('comments/{comment}/toggle', [Admin\CommentController::class, 'toggle'])->name('comments.toggle');
    Route::delete('comments/{comment}', [Admin\CommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('subscribers', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
    Route::get('subscribers/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
    Route::delete('subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');

    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/admin', [Admin\UserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::delete('users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Page content: /admin/content/home, /about, /service, /contact, /shared
    Route::get('content/{page}', [Admin\ContentController::class, 'edit'])->name('content.edit');
    Route::put('content/{page}', [Admin\ContentController::class, 'update'])->name('content.update');
    Route::post('content/{page}/{section}/reset', [Admin\ContentController::class, 'reset'])->name('content.reset');

    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
});

// Uploaded files when the public/storage link is missing (many shared hosts don't allow
// `php artisan storage:link`). With the link in place the web server serves them directly.
Route::get('storage/{path}', function (string $path) {
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    abort_unless(! str_contains($path, '..') && $disk->exists($path), 404);

    return $disk->response($path, null, ['Cache-Control' => 'public, max-age=604800']);
})->where('path', '.*')->name('storage.fallback');
