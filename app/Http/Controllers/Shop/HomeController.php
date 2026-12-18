<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $product = Product::latest('id')->paginate(6);
        $comment = Comment::with('replies')->latest('id')->paginate(4);
        $reply = $comment->getCollection()->flatMap->replies;
        $categories = Category::orderBy('category_name')->get();

        return view('home.userpage', compact('product', 'comment', 'reply', 'categories'));
    }

    public function redirect()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->usertype == '1') {
            return redirect()->route('admin.dashboard');
        }

        return $this->index();
    }
}
