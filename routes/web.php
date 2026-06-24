<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RestaurantController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🟢 【修正】guest:admin のグループを完全に削除し、誰でもアクセスできるように外に出しました
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('restaurants', RestaurantController::class)->only('index', 'show')->middleware('guest:admin');

// 【修正】一般ユーザーがログイン（auth）かつメール認証済み（verified）の時にアクセスできるルート
Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::resource('user', UserController::class)->only(['index', 'edit', 'update']);
});

// 一般ユーザー用の認証ルート（Breeze標準など）
require __DIR__.'/auth.php';

// ============================================================
// 管理者（Admin）用ルーティング
// ============================================================

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    // 【1】管理者としてログインしていない状態（ゲスト）でもアクセスできるルート
    Route::group(['middleware' => 'guest:admin'], function () {
        Route::get('login', [Admin\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [Admin\Auth\AuthenticatedSessionController::class, 'store']);
    });

    // 【2】管理者ログイン済み（auth:admin）でないとアクセスできないルート
    Route::group(['middleware' => 'auth:admin'], function () {
        // 管理者トップ（ホーム）
        Route::get('home', [Admin\HomeController::class, 'index'])->name('home');

        // 各種リソース管理
        Route::resource('users', Admin\UserController::class)->only(['index', 'show']);
        Route::resource('restaurants', Admin\RestaurantController::class);
        Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

        // 会社概要 (Company)
        Route::get('company', [CompanyController::class, 'index'])->name('company.index');
        Route::get('company/edit', [CompanyController::class, 'edit'])->name('company.edit');
        Route::patch('company', [CompanyController::class, 'update'])->name('company.update');

        // 利用規約 (Terms)
        Route::get('terms', [TermController::class, 'index'])->name('terms.index');
        Route::get('terms/{term}/edit', [TermController::class, 'edit'])->name('terms.edit');
        Route::patch('terms/{term}', [TermController::class, 'update'])->name('terms.update');

        // ログアウト（POSTメソッド）
        Route::post('logout', [Admin\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
