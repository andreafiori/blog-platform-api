<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');
        $requiredOrSometimes = $isUpdate ? ['sometimes', 'required'] : ['required'];

        return [
            'title' => [...$requiredOrSometimes, 'string', 'max:255'],
            'content' => [...$requiredOrSometimes, 'string'],
            'category' => [...$requiredOrSometimes, 'string', 'max:255'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:100'],
        ];
    }
}
