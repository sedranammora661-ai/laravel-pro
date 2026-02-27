<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'per_page'    => ['nullable','integer','min:1','max:50'],
            'page'        => ['nullable','integer','min:1'],
            'category_id' => ['nullable','integer','exists:categories,id'],
            'tag_id'      => ['nullable','integer','exists:tags,id'],
            'search'      => ['nullable','string','max:200'],
        ];
    }
}
