<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:delivery,dinein'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:32'],
            'delivery_address' => ['required_if:type,delivery', 'nullable', 'string', 'max:2000'],
            'table_id' => ['required_if:type,dinein', 'nullable', 'integer', 'exists:restaurant_tables,id'],
        ];
    }
}
