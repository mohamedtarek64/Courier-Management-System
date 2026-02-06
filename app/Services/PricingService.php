<?php

namespace App\Services;

use App\Models\Zone;

class PricingService
{
    /**
     * Calculate the shipping cost based on shipment details.
     *
     * @param array $data
     * @return array
     */
    public function calculate(array $data): array
    {
        $zone = Zone::find($data['recipient_zone_id']);
        $basePrice = $zone->base_price;

        // Weight Surcharge: 10 per extra kg
        $weightSurcharge = $data['weight'] > 1 ? ($data['weight'] - 1) * 10 : 0; 
        
        // Express Fee
        $expressFee = in_array($data['shipment_type'], ['express', 'same_day']) ? 20 : 0;
        
        // Fragile Fee
        $fragileFee = $data['content_type'] === 'fragile' ? 15 : 0;
        
        $shippingCost = $basePrice + $weightSurcharge + $expressFee + $fragileFee;
        
        // COD Fee (2%)
        $codFee = $data['payment_method'] === 'cod' ? ($data['cod_amount'] * 0.02) : 0;
        
        return [
            'shipping_cost' => $shippingCost,
            'cod_fee' => $codFee,
            'total_amount' => $shippingCost + ($data['payment_method'] === 'cod' ? $data['cod_amount'] : 0) + $codFee
        ];
    }
}
