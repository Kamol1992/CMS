<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SectionCardController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [App\Http\Controllers\HomeController::class, 'show'])->name('home');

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

Route::middleware('auth')->group(function () {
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


    // home route
    Route::get('/panel/home/create', [App\Http\Controllers\HomeController::class, 'create'])->name('panel.home.create');
    Route::post('/panel/home/store', [App\Http\Controllers\HomeController::class, 'store'])->name('panel.home.store');
    Route::get('/panel/home/edit', [App\Http\Controllers\HomeController::class, 'edit'])->name('panel.home.edit');
    Route::put('/panel/home/update', [App\Http\Controllers\HomeController::class, 'update'])->name('panel.home.update');

    // Baner Routes
    Route::post('/panel/home/baner_create', [App\Http\Controllers\BanerController::class, 'store'])->name('panel.baner.store');
    Route::put('/panel/home/baner_update/{baner}', [App\Http\Controllers\BanerController::class, 'update'])->name('panel.baner.update');

    // Menu Routes
    Route::get('/panel/menu/create', [App\Http\Controllers\MenuController::class, 'create'])->name('panel.menu.create');
    Route::get('/panel/menu/edit', [App\Http\Controllers\MenuController::class, 'edit'])->name('panel.menu.edit');
    Route::post('/panel/menu/store', [App\Http\Controllers\MenuController::class, 'store'])->name('panel.menu.store');
    Route::delete('/panel/menu/remove/{id}', [App\Http\Controllers\MenuController::class, 'remove'])->name('panel.menu.remove');
    Route::put('/panel/menu/{menu}', [App\Http\Controllers\MenuController::class, 'update'])->name('panel.menu.update');

    //Section Routes
    // Route::post('/panel/pages/{page}/sections',[SectionController::class, 'store'])->name('panel.pages.sections.store');
    Route::post('/panel/sections/{ownerType}/{ownerId}',[SectionController::class, 'store'])->where(['ownerType' => 'page|home|post','ownerId' => '[0-9]+',])->name('panel.sections.store');
    Route::put('/panel/sections/{section}',[SectionController::class, 'update'])->where(['section' => '[0-9]+',])->name('panel.sections.update');
    // Lista elementów przypisanych do sekcji
    Route::get('/panel/sections/{section}/cards', [SectionCardController::class, 'index'])->whereNumber('section')->name('panel.sections.cards.index');
    // Dodawanie elementu do sekcji
    Route::post('/panel/sections/{section}/cards', [SectionCardController::class, 'store'])->whereNumber('section')->name('panel.sections.cards.store');
    // Edycja elementu sekcji
    Route::put('/panel/sections/{section}/cards/{card}', [SectionCardController::class, 'update'])->whereNumber('section')->whereNumber('card')->name('panel.sections.cards.update');
    // Usuwanie elementu sekcji
    Route::delete('/panel/sections/{section}/cards/{card}', [SectionCardController::class, 'destroy'])->whereNumber('section')->whereNumber('card')->name('panel.sections.cards.destroy');
    Route::delete('/panel/sections/{section}', [SectionController::class, 'destroy'])->whereNumber('section')->name('panel.sections.destroy');

    // Footer Routes
    Route::get('/panel/footer/create', [App\Http\Controllers\FooterController::class, 'create'])->name('panel.footer.create');
    Route::get('/panel/footer/edit', [App\Http\Controllers\FooterController::class, 'edit'])->name('panel.footer.edit');
    Route::post('/panel/footer/store', [App\Http\Controllers\FooterController::class, 'storeMany'])->name('panel.footer.store');
    // Route::put('/panel/footer/update', [App\Http\Controllers\FooterController::class, 'update'])->name('panel.footer.update');
    Route::put('/footer/update', [FooterController::class, 'massUpdate']) ->name('panel.footer.update');
    // Route::get('/footer', [App\Http\Controllers\FooterController::class, 'show'])->name('footer.show');

    //Settings Routes
    Route::get('/panel/settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('panel.settings.index');
    Route::put('/panel/settings/update', [App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
    Route::delete('/panel/settings/image/{key}', [SettingsController::class, 'removeImage'])->name('settings.remove-image');

});




// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Auth::routes();

// Landing Page Routes
Route::get('/{page}', [App\Http\Controllers\LandingController::class, 'show'])->name('landing.show');

Auth::routes(['verify' => true]);

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
