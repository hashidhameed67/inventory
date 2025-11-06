<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'product_id' => ['required','exists:products,id'],
            'warehouse_id' => ['required','exists:warehouses,id'],
            'quantity' => ['required','integer','min:0'],
            'expires_at' => ['nullable','date_format:Y-m-d H:i:s']
        ];
    }
}
