<?php

namespace App\Exports;

use App\Models\Shipment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ShipmentsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Shipment::select('tracking_number', 'recipient_name', 'recipient_phone', 'status', 'total_amount')->get();
    }

    public function headings(): array
    {
        return [
            'Tracking Number',
            'Recipient',
            'Phone',
            'Status',
            'Total Amount',
        ];
    }
}
