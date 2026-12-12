
<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NovelController as AdminNovelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NovelController;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::query()
        ->withCount('novels')
        ->with(['novels' => static function (HasMany $query): void {
            $query->latest('id')->take(2);
        }])
        ->orderBy('name')
        ->get();

    $continueReading = auth()->check()
        ? auth()->user()->readingHistories()->with('novel.category')->first()?->novel
        : null;

    return view('home', compact('categories', 'continueReading'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/novels', [NovelController::class, 'index'])->name('novels.index');
Route::middleware('auth')->group(function () {
    Route::get('/reading-history', [NovelController::class, 'readingHistory'])->name('novels.history');
    Route::post('/novels/{novel}/reading-progress', [NovelController::class, 'updateReadingProgress'])->name('novels.progress');
    Route::get('/novels/{novel}', [NovelController::class, 'show'])->name('novels.show');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('novels', AdminNovelController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('categories', CategoryController::class)
        ->only(['index', 'create', 'store', 'destroy']);

});
