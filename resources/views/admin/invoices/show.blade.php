<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Invoice Details') }}: {{ $customer->name }} - {{ $stats['month'] }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('invoices.export_pdf', ['customer' => $customer->id, 'month' => $stats['month']]) }}" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition">
                    DOWNLOAD PDF
                </a>
                <button onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white text-xs font-bold rounded-xl shadow-lg hover:bg-black transition">
                    PRINT INVOICE
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 print:p-0">
                <!-- Invoice Header -->
                <div class="flex justify-between border-b-4 border-indigo-600 pb-8 mb-8">
                    <div>
                        <h1 class="text-4xl font-black text-indigo-600 mb-2">INVOICE</h1>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Courier Management System</p>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-gray-900">{{ $customer->name }}</div>
                        <div class="text-xs text-gray-500">{{ $customer->phone }}</div>
                        <div class="text-xs text-gray-500">{{ $customer->address }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-8 mb-12">
                    <div class="bg-gray-50 p-4 rounded-2xl">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Invoice Period</p>
                        <p class="font-bold text-gray-900">{{ $stats['month'] }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-2xl">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Shipments</p>
                        <p class="font-bold text-gray-900">{{ $stats['total_shipments'] }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-2xl">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Invoice Date</p>
                        <p class="font-bold text-gray-900">{{ now()->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Shipments Table -->
                <table class="w-full text-left text-sm mb-12">
                    <thead>
                        <tr class="border-b-2 border-gray-100">
                            <th class="pb-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Date</th>
                            <th class="pb-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Tracking #</th>
                            <th class="pb-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Recipient</th>
                            <th class="pb-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest text-right">Fee</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shipments as $shipment)
                            <tr class="border-b border-gray-50 last:border-0">
                                <td class="py-4 text-gray-500">{{ $shipment->created_at->format('M d') }}</td>
                                <td class="py-4 font-mono font-bold">{{ $shipment->tracking_number }}</td>
                                <td class="py-4">
                                    <div class="font-medium">{{ $shipment->recipient_name }}</div>
                                    <div class="text-[10px] text-gray-400">{{ $shipment->recipientZone->name }}</div>
                                </td>
                                <td class="py-4 text-right font-bold">{{ number_format($shipment->shipping_cost, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Totals -->
                <div class="flex justify-end pt-8 border-t-2 border-gray-100">
                    <div class="w-64 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Subtotal:</span>
                            <span class="font-bold">{{ number_format($stats['total_shipping_cost'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Tax (0%):</span>
                            <span class="font-bold">0.00</span>
                        </div>
                        <div class="flex justify-between text-2xl font-black text-indigo-600 pt-3 border-t">
                            <span>Total Due:</span>
                            <span>{{ number_format($stats['total_shipping_cost'], 2) }} <span class="text-xs">L.E</span></span>
                        </div>
                    </div>
                </div>

                <div class="mt-20 pt-8 border-t text-center text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] print:mt-10">
                    Thank you for your business!
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    @media print {
        header, .header, nav, footer, button {
            display: none !important;
        }
        body {
            background-color: white !important;
        }
        .py-12 {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
    }
</style>
