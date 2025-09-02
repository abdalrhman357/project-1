<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dishes' => 'required|array',
            'dishes.*.id' => 'required|exists:dishes,id',
            'dishes.*.quantity' => 'required|integer|min:1',
        ];
    }
    public function messages(): array
    {
        return [
            'dishes.required' => 'A dishes is required',
            'dishes.array' => 'A dishes is array',
            'dishes.*.id.required' => 'A dish_id is required',
            'dishes.*.quantity.required' => 'A quantity is required',
            'dishes.*.quantity.integer' => 'A quantity is integer',
            'dishes.*.quantity.min:1' => 'minimum quantity is one',
        ];
    }
}
