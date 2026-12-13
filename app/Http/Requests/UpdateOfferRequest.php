<?php

namespace App\Http\Requests;

class UpdateOfferRequest extends StoreOfferRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',

            'discount_percentage' => 'required|numeric|min:0|max:100',

            'image' => 'nullable|string',

            'is_active' => 'boolean',

            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',

            'foods' => 'required|array|min:1',
            'foods.*' => 'exists:foods,id',
        ];
    }
}
