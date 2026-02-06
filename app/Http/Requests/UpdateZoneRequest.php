<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateZoneRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ];
    }
}
