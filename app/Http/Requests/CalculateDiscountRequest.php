<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateDiscountRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'total_sebelum_diskon' => 'required|numeric|min:0',
            'discounts' => 'required|array|min:1',
            'discounts.*.diskon' => 'required|numeric|min:0|max:100',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
