<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Corporate Invoicing') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Monthly Summaries per Customer</h3>
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="p-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Customer</th>
                                <th class="p-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Period</th>
                                <th class="p-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Shipments</th>
                                <th class="p-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">COD Collected</th>
                                <th class="p-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Total Fees</th>
                                <th class="p-4 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoices as $invoice)
                                <tr class="border-b hover:bg-gray-50 transition-colors">
                                    <td class="p-4">
                                        <div class="font-bold text-gray-900">{{ $invoice->customer->name }}</div>
                                        <div class="text-[10px] text-gray-400">{{ $invoice->customer->phone }}</div>
                                    </td>
                                    <td class="p-4 font-medium text-indigo-600">{{ $invoice->month }}</td>
                                    <td class="p-4 text-center">{{ $invoice->total_shipments }}</td>
                                    <td class="p-4 font-bold text-green-600">{{ number_format($invoice->total_cod_collected, 2) }}</td>
                                    <td class="p-4 font-black">{{ number_format($invoice->total_shipping_cost, 2) }}</td>
                                    <td class="p-4">
                                        <a href="{{ route('invoices.show', ['customer' => $invoice->customer_id, 'month' => $invoice->month]) }}" class="px-3 py-1 bg-gray-800 text-white text-[10px] font-bold rounded hover:bg-black transition whitespace-nowrap">VIEW DETAILS</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
