<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment_product;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function viewAll()
    {
        $product = Product::latest('id')->paginate(9);
        $categories = Category::orderBy('category_name')->get();

        return view('home.view_all_product', compact('product', 'categories'));
    }

    public function details($id)
    {
        $product = Product::findOrFail($id);
        $comment_product = Comment_product::with('replies')
            ->where('product_id', $product->id)
            ->latest('id')
            ->paginate(6);
        $reply = $comment_product->getCollection()->flatMap->replies;

        return view('home.product_details', compact('product', 'comment_product', 'reply'));
    }

    public function search(Request $request)
    {
        $searchText = trim((string) $request->search);
        $search_text = $searchText;
        $product = Product::search($searchText)->latest('id')->paginate(9)->withQueryString();

        return view('home.view_search_product', compact('product', 'searchText', 'search_text'));
    }

    public function viewByCategory($id)
    {
        $categories = Category::orderBy('category_name')->get();
        $categori = Category::findOrFail($id);
        $categoriesName = $categori->category_name;
        $product = Product::where('category', $categoriesName)->latest('id')->paginate(9);

        return view('home.view_product_category', compact('product', 'categories', 'categoriesName'));
    }
}
