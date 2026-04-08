<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LessonRequest extends FormRequest
{
    public function rules()
    {
        return [
            'course_id' => 'required|exists:courses,id',
            'title'     => 'required|string|max:255',
            'content'   => 'required|string',
            'video_url' => 'nullable|url',
            'order'     => 'nullable|integer|min:0',
        ];
    }

    public function messages()
    {
        return [
            'course_id.required' => 'Bạn phải chọn một khóa học.',
            'course_id.exists'   => 'Khóa học chọn không tồn tại.',
            'title.required'     => 'Tiêu đề bài học là bắt buộc.',
            'title.max'          => 'Tiêu đề không được vượt quá 255 ký tự.',
            'content.required'   => 'Nội dung bài học là bắt buộc.',
            'video_url.url'      => 'Đường dẫn video phải là URL hợp lệ.',
            'order.integer'      => 'Thứ tự phải là số nguyên.',
            'order.min'          => 'Thứ tự không được nhỏ hơn 0.',
        ];
    }
}
