<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest('id')->paginate(15);
        return view('admin.show_product', compact('products'));
    }

    public function create()
    {
        $category = Category::all();
        return view('admin.product', compact('category'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        unset($data['image'], $data['dis_price']);

        $product = new Product($data);

        if ($request->hasFile('image')) {
            $product->image = $this->storeImage($request->file('image'));
        }

        $product->discount_price = $request->dis_price;
        $product->save();

        return redirect()->back()->with('message', 'Sản phẩm đã được thêm thành công');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $category = Category::all();
        return view('admin.update_product', compact('product', 'category'));
    }

    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $oldImage = $product->image;

        $data = $request->validated();
        unset($data['image'], $data['dis_price']);
        $product->fill($data);

        if ($request->hasFile('image')) {
            $product->image = $this->storeImage($request->file('image'));
            $this->deleteImageIfUnused($oldImage, $product->id);
        }

        $product->discount_price = $request->dis_price;
        $product->save();

        return redirect()->back()->with('message', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $oldImage = $product->image;
        $productId = $product->id;
        $product->delete();

        $this->deleteImageIfUnused($oldImage, $productId);

        return redirect()->back()->with('message', 'Xóa Sản phẩm thành công');
    }

    private function storeImage(UploadedFile $image): string
    {
        $imagename = Str::uuid() . '.' . $image->extension();
        $image->move(public_path('product'), $imagename);

        return $imagename;
    }

    private function deleteImageIfUnused(?string $filename, int $excludeProductId): void
    {
        if (empty($filename)) {
            return;
        }

        $stillReferenced = Product::where('image', $filename)
            ->where('id', '!=', $excludeProductId)
            ->exists();

        if ($stillReferenced) {
            return;
        }

        $path = public_path('product/' . basename($filename));
        if (is_file($path)) {
            @unlink($path);
        }
    }

    public function search(Request $request)
    {
        $searchText = trim((string) $request->search_products);
        $products = Product::search($searchText)->latest('id')->paginate(15)->withQueryString();

        return view('admin.show_product', compact('products'));
    }
}
