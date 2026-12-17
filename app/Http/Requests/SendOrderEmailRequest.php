<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendOrderEmailRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'greeting' => 'required|string|max:255',
            'firstline' => 'required|string|max:500',
            'body' => 'required|string|max:2000',
            'button' => 'nullable|string|max:100',
            'url' => 'nullable|url|starts_with:http://,https://|max:500',
            'lastline' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'greeting.required' => 'Vui lòng nhập lời chào.',
            'firstline.required' => 'Vui lòng nhập dòng mở đầu.',
            'body.required' => 'Vui lòng nhập nội dung email.',
            'url.url' => 'Đường dẫn nút bấm không hợp lệ.',
            'url.starts_with' => 'Đường dẫn phải bắt đầu bằng http:// hoặc https://.',
        ];
    }
}
