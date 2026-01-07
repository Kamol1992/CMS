<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Logowanie
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rejestracj
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Weryfikacja e-mail
Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');


Route::get('/language/{locale}', [LanguageController::class, 'change'])->name('language.change');


// Panel Dashboard
Route::get('/panel', [App\Http\Controllers\PanelController::class, 'show'])->name('panel');

//Post Routes
Route::get('/panel/post/create', [App\Http\Controllers\PostController::class, 'create'])->name('panel.post.create');
Route::post('/post/store', [App\Http\Controllers\PostController::class, 'store'])->name('panel.post.store');
Route::get('/panel/post', [App\Http\Controllers\PostController::class, 'index'])->name('panel.post.index');
Route::get('/panel/post/edit/{post}', [App\Http\Controllers\PostController::class, 'edit'])->name('panel.post.edit');
Route::put('/panel/post/update/{post}', [App\Http\Controllers\PostController::class, 'update'])->name('panel.post.update');
Route::delete('/panel/post/remove/{post}', [App\Http\Controllers\PostController::class, 'remove'])->name('panel.post.remove');
// Blog Routes
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// Page Routes
Route::get('/panel/page', [App\Http\Controllers\PageController::class, 'index'])->name('panel.page.index');
Route::get('/panel/page/create', [App\Http\Controllers\PageController::class, 'create'])->name('panel.page.create');
Route::post('/page/store', [App\Http\Controllers\PageController::class, 'store'])->name('panel.page.store');
Route::get('/panel/page/edit/{page}', [App\Http\Controllers\PageController::class, 'edit'])->name('panel.page.edit');
Route::put('/panel/page/update/{page}', [App\Http\Controllers\PageController::class, 'update'])->name('panel.page.update');
Route::delete('/panel/page/remove/{page}', [App\Http\Controllers\PageController::class, 'remove'])->name('panel.page.remove');

// Landing Page Routes
Route::get('/{page}', [App\Http\Controllers\LandingController::class, 'show'])->name('landing.show');

Auth::routes(['verify' => true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
