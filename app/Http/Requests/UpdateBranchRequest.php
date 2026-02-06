<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBranchRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:branches,code,' . $this->route('branch')->id,
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'manager_id' => 'nullable|exists:users,id',
            'is_hub' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
