<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Financial Settlements') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Shipments</p>
                    <p class="text-2xl font-black text-gray-900">{{ $stats['total_shipments'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-green-600 uppercase tracking-widest mb-1">Delivered</p>
                    <p class="text-2xl font-black text-gray-900">{{ $stats['delivered'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-amber-600 uppercase tracking-widest mb-1">COD Collected</p>
                    <p class="text-2xl font-black text-gray-900">{{ number_format($stats['cod_collected'], 2) }} <span class="text-xs font-normal">L.E</span></p>
                </div>
                <div class="bg-indigo-600 p-6 rounded-xl shadow-lg border border-indigo-700">
                    <p class="text-xs font-bold text-indigo-100 uppercase tracking-widest mb-1">Commission Earned</p>
                    <p class="text-2xl font-black text-white">{{ number_format($stats['commission'], 2) }} <span class="text-xs font-normal">L.E</span></p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Detailed Breakdown</h3>
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="pb-3 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Tracking #</th>
                                <th class="pb-3 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Date</th>
                                <th class="pb-3 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Destination</th>
                                <th class="pb-3 font-bold text-gray-400 uppercase text-[10px] tracking-widest">COD Amount</th>
                                <th class="pb-3 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Status</th>
                                <th class="pb-3 font-bold text-gray-400 uppercase text-[10px] tracking-widest">COD Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shipments as $shipment)
                                <tr class="border-b last:border-0 hover:bg-gray-50 transition-colors">
                                    <td class="py-4 font-mono font-bold text-indigo-600">{{ $shipment->tracking_number }}</td>
                                    <td class="py-4 text-gray-500">{{ $shipment->updated_at->format('M d, Y') }}</td>
                                    <td class="py-4 font-medium">{{ $shipment->recipientZone->name }}</td>
                                    <td class="py-4 font-bold">{{ number_format($shipment->cod_amount, 2) }}</td>
                                    <td class="py-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $shipment->status == 'delivered' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ str_replace('_', ' ', $shipment->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4">
                                        @if($shipment->is_cod_collected)
                                            <span class="text-green-600 flex items-center text-xs font-bold">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                COLLECTED
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $shipments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
