<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Subscribed;
use App\Http\Middleware\NotSubscribed;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController as AdminAuthenticatedSessionController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RestaurantController as AdminRestaurantController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\TermController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('restaurants', RestaurantController::class)->only('index', 'show')->middleware('guest:admin');

// ダッシュボード（Breeze標準）
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 一般ユーザーがログイン（auth）かつメール認証済み（verified）の時にアクセスできるルート
Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::resource('user', UserController::class)->only(['index', 'edit', 'update']);

    Route::resource('restaurants.reviews', ReviewController::class)->only(['index']);

    // プロファイル管理（Breeze標準）
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 有料会員（加入済み）だけがアクセスできるルート
    Route::group(['middleware' => [Subscribed::class]], function () {
        Route::resource('restaurants.reviews', ReviewController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::get('subscription/edit', [SubscriptionController::class, 'edit'])->name('subscription.edit');
        Route::patch('subscription', [SubscriptionController::class, 'update'])->name('subscription.update');
        Route::get('subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
        Route::delete('subscription', [SubscriptionController::class, 'destroy'])->name('subscription.destroy');
    });

    // 有料プラン未加入（無料会員）がアクセスするルート
    Route::group(['middleware' => [NotSubscribed::class]], function () {
        Route::get('subscription/create', [SubscriptionController::class, 'create'])->name('subscription.create');
        Route::post('subscription', [SubscriptionController::class, 'store'])->name('subscription.store');
    });
});

// 一般ユーザー用の認証ルート（Breeze標準）
require __DIR__.'/auth.php';

// ============================================================
// 管理者（Admin）用ルーティング
// ============================================================

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    // 【1】管理者としてログインしていない状態（ゲスト）でもアクセスできるルート
    Route::group(['middleware' => 'guest:admin'], function () {
        Route::get('login', [AdminAuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AdminAuthenticatedSessionController::class, 'store']);
    });

    // 【2】管理者ログイン済み（auth:admin）でないとアクセスできないルート
    Route::group(['middleware' => 'auth:admin'], function () {
        // 管理者トップ（ホーム）
        Route::get('home', [AdminHomeController::class, 'index'])->name('home');

        // 各種リソース管理
        Route::resource('users', AdminUserController::class)->only(['index', 'show']);
        Route::resource('restaurants', AdminRestaurantController::class);
        Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);

        // 会社概要 (Company)
        Route::get('company', [CompanyController::class, 'index'])->name('company.index');
        Route::get('company/edit', [CompanyController::class, 'edit'])->name('company.edit');
        Route::patch('company', [CompanyController::class, 'update'])->name('company.update');

        // 利用規約 (Terms)
        Route::get('terms', [TermController::class, 'index'])->name('terms.index');
        Route::get('terms/{term}/edit', [TermController::class, 'edit'])->name('terms.edit');
        Route::patch('terms/{term}', [TermController::class, 'update'])->name('terms.update');

        // ログアウト（POSTメソッド）
        Route::post('logout', [AdminAuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
