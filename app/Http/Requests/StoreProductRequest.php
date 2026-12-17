<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string|exists:categories,category_name',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'dis_price' => 'nullable|numeric|min:0|lte:price',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Vui lòng nhập tên sản phẩm',
            'description.required' => 'Vui lòng nhập mô tả sản phẩm',
            'price.required' => 'Vui lòng nhập giá sản phẩm',
            'price.numeric' => 'Giá sản phẩm phải là số',
            'quantity.required' => 'Vui lòng nhập số lượng sản phẩm',
            'category.required' => 'Vui lòng chọn danh mục sản phẩm',
            'category.exists' => 'Danh mục sản phẩm không tồn tại',
            'image.required' => 'Vui lòng chọn hình ảnh',
            'image.image' => 'File tải lên phải là hình ảnh',
            'image.mimes' => 'Chỉ chấp nhận định dạng ảnh jpeg, png, jpg, gif, webp',
            'dis_price.lte' => 'Giá khuyến mãi phải nhỏ hơn hoặc bằng giá gốc',
        ];
    }
}
