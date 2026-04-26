<?php

namespace App\Http\Controllers\Admin\Auth; // namespaceのAuthは大文字が一般的です

use App\Http\Controllers\Controller;
// LoginRequestは一般ユーザー用のため、通常のRequestを使用します
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('admin.auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. 入力値のバリデーション
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. 'admin'ガードを指定してログインを試行する
        // これにより、usersテーブルではなくadminsテーブルを参照するようになります
        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {

            // ログイン成功：セッションを再生成（セキュリティ対策）
            $request->session()->regenerate();

            // 管理者トップページへリダイレクト
            return redirect()->intended(RouteServiceProvider::ADMIN_HOME);
        }

        // 3. ログイン失敗：エラーメッセージを返して元の画面に戻る
        return back()->withErrors([
            'email' => 'ログイン情報が登録されていません。',
        ])->onlyInput('email');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // adminガードでログアウト
        Auth::guard('admin')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
