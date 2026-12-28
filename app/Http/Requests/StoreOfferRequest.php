<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'discount_percentage' => ['required', 'numeric', 'min:1', 'max:99'],
            'image' => ['nullable', 'string', 'max:2048'],
            'end_date' => ['required', 'date', 'after:now'],
            'foods' => ['required', 'array', 'size:1'],
            'foods.0' => ['required', 'integer', 'exists:foods,id'],
        ];
    }
}
