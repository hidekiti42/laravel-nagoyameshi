<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// 一般ユーザー用の認証ルート（Breeze標準など）
require __DIR__.'/auth.php';

// ============================================================
// 管理者（Admin）用ルーティング
// ============================================================

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    // 【1】ログインしていない状態（ゲスト）でもアクセスできるルート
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

        // ログアウト（POSTメソッド）
        Route::post('logout', [Admin\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });

});
