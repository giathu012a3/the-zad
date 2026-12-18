<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Comment_product;
use App\Models\Product;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function comments()
    {
        $comment = Comment::latest('id')->paginate(15);
        return view('admin.Comment', compact('comment'));
    }

    public function productComments()
    {
        $comment = Comment_product::with('product')->latest('id')->paginate(15);
        $product = Product::all();
        return view('admin.Comment_product', compact('comment', 'product'));
    }

    public function destroyComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return redirect()->back()->with('message', 'Xóa bình luận thành công');
    }

    public function destroyProductComment($id)
    {
        $comment = Comment_product::findOrFail($id);
        $comment->delete();

        return redirect()->back()->with('message', 'Xóa bình luận thành công');
    }

    public function searchComment(Request $request)
    {
        $searchText = trim((string) $request->search_comment);
        $comment = Comment::when($searchText !== '', function ($q) use ($searchText) {
                $q->where('name', 'LIKE', "%{$searchText}%")
                  ->orWhere('comments', 'LIKE', "%{$searchText}%")
                  ->orWhere('created_at', 'LIKE', "%{$searchText}%");
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.Comment', compact('comment'));
    }

    public function searchProductComment(Request $request)
    {
        $product = Product::all();
        $searchText = trim((string) $request->search_comment_product);

        $comment = Comment_product::with('product')
            ->when($searchText !== '', function ($q) use ($searchText) {
                $q->where(function ($query) use ($searchText) {
                    $query->where('name', 'LIKE', "%{$searchText}%")
                        ->orWhere('comments', 'LIKE', "%{$searchText}%")
                        ->orWhere('created_at', 'LIKE', "%{$searchText}%");
                })
                ->orWhereHas('product', function ($query) use ($searchText) {
                    $query->where('title', 'LIKE', "%{$searchText}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.Comment_product', compact('comment', 'product'));
    }
}
