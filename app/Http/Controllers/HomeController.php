<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index() {
        // 1. もし「管理者」としてログインしているなら、管理者用のホームへ強制移動させる
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.home');
        }

        // 2. ログインしていない人、または一般会員には、お店のデータを取得して会員側トップページを表示する
        $highly_rated_restaurants = Restaurant::withAvg('reviews', 'score')->orderBy('reviews_avg_score', 'desc')->take(6)->get();
        $categories = Category::all();
        $new_restaurants = Restaurant::orderBy('created_at', 'desc')->take(6)->get();

        return view('home', compact('highly_rated_restaurants', 'categories', 'new_restaurants'));
    }
}
