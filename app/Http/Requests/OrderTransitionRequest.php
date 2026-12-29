<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderTransitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    'preparing',
                    'ready',
                    'served',
                    'out_for_delivery',
                    'delivered',
                ]),
            ],
            'reason' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
