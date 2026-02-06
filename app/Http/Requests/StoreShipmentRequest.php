<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'branch_id' => 'required|exists:branches,id',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'recipient_address' => 'required|string',
            'recipient_zone_id' => 'required|exists:zones,id',
            'shipment_type' => 'required|in:standard,express,same_day',
            'content_type' => 'required|in:documents,fragile,valuable,standard',
            'weight' => 'required|numeric|min:0',
            'declared_value' => 'required|numeric|min:0',
            'payment_method' => 'required|in:prepaid,cod',
            'cod_amount' => 'required_if:payment_method,cod|numeric|min:0',
            'notes' => 'nullable|string',
            'special_instructions' => 'nullable|string',
        ];
    }
}
