<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'entrance'])->name('entrance');
Route::get('/u-aim', [SiteController::class, 'home'])->name('home');

Route::prefix('family')->name('family.')->group(function () {
    Route::get('/', [SiteController::class, 'professor'])->name('professor');
    Route::get('/bio', [SiteController::class, 'bio'])->name('bio');
    Route::get('/{page}', [SiteController::class, 'familyPage'])->name('page')
        ->whereIn('page', ['research-associate-professor', 'members', 'visiting-students', 'alumni']);
});

Route::prefix('research')->name('research.')->group(function () {
    Route::get('/', [SiteController::class, 'research'])->name('index');
    Route::get('/topics/{topic}', [SiteController::class, 'researchTopic'])->name('topic');
    Route::get('/{page}', [SiteController::class, 'researchPage'])->name('page')->whereIn('page', ['related-links', 'software']);
});

Route::get('/publications/{list}', [PublicationController::class, 'show'])->name('publications.show');
Route::redirect('/publications', '/publications/international');

Route::get('/lectures', [SiteController::class, 'lectures'])->name('lectures');
Route::get('/intranet', [SiteController::class, 'intranet'])->name('intranet');
Route::get('/search', [SiteController::class, 'search'])->name('search');
Route::get('/page/{slug}', [SiteController::class, 'page'])->name('pages.show');

Route::get('/board/{board}', [BoardController::class, 'show'])->name('boards.show');
Route::get('/board/{board}/{post}', [BoardController::class, 'post'])->name('boards.post')->whereNumber('post');
Route::get('/board/{board}/{post}/files/{attachment}', [BoardController::class, 'download'])->name('boards.download');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Old Gnuboard URLs (/xxx.php, /bbs/board.php?bo_table=..., /u-aim/xxx.php) -> 301 to the new pages.
Route::get('/{legacy}', LegacyRedirectController::class)
    ->where('legacy', '(u-aim/)?([a-z0-9_]+\.php|bbs/[a-z_]+\.php|u-aim/?)')
    ->name('legacy.redirect');
