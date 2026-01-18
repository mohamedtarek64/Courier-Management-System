<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Courier Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Today's Deliveries</div>
                    <div class="text-3xl font-black text-indigo-600">{{ $assignedShipments->where('status', 'delivered')->count() }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Pending</div>
                    <div class="text-3xl font-black text-amber-600">{{ $assignedShipments->where('status', 'assigned')->count() }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Out for Delivery</div>
                    <div class="text-3xl font-black text-blue-600">{{ $assignedShipments->where('status', 'out_for_delivery')->count() }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Failed Attempts</div>
                    <div class="text-3xl font-black text-red-600">{{ $assignedShipments->where('status', 'failed')->count() }}</div>
                </div>
            </div>

            <!-- Active Shipments -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-xl font-black uppercase tracking-tighter">Active Shipments</h3>
                </div>

                <div class="p-6 space-y-4">
                    @forelse ($assignedShipments as $shipment)
                        <div class="border border-gray-100 rounded-2xl p-6 hover:shadow-md transition-shadow" x-data="{ open: false, signaturePad: null }">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <span class="text-sm font-black text-indigo-600 font-mono">{{ $shipment->tracking_number }}</span>
                                        @php
                                            $statusColors = [
                                                'assigned' => 'bg-amber-100 text-amber-700',
                                                'out_for_delivery' => 'bg-blue-100 text-blue-700',
                                                'delivered' => 'bg-green-100 text-green-700',
                                                'failed' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp
                                        <span class="px-2 py-1 text-[9px] font-black uppercase tracking-widest rounded-full {{ $statusColors[$shipment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ str_replace('_', ' ', $shipment->status) }}
                                        </span>
                                    </div>
                                    <div class="text-sm font-bold text-gray-900">{{ $shipment->recipient_name }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $shipment->recipient_address }}</div>
                                    <div class="text-xs text-gray-400 mt-1">Zone: {{ $shipment->recipientZone->name }}</div>
                                    @if($shipment->payment_method === 'cod')
                                        <div class="mt-2 inline-flex items-center px-2 py-1 bg-amber-50 text-amber-700 text-[10px] font-bold rounded">
                                            COD: {{ number_format($shipment->cod_amount, 2) }} L.E
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-col space-y-2">
                                    @if($shipment->status !== 'delivered' && $shipment->status !== 'failed')
                                        <button @click="open = true; $nextTick(() => {
                                            const canvas = document.getElementById('signature-{{ $shipment->id }}');
                                            signaturePad = new SignaturePad(canvas);
                                        })" type="button" class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-2 px-4 rounded-xl shadow transition">
                                            DELIVERED
                                        </button>
                                        
                                        <form action="{{ route('courier.update_status', $shipment) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="out_for_delivery">
                                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-4 rounded-xl shadow transition">
                                                OUT FOR DELIVERY
                                            </button>
                                        </form>

                                        <button @click="open = true" type="button" class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-4 rounded-xl shadow transition">
                                            FAILED
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Signature Modal -->
                            <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-cloak>
                                <div class="bg-white rounded-3xl p-8 max-w-sm w-full shadow-2xl">
                                    <h3 class="text-lg font-black mb-4">Confirm Delivery</h3>
                                    <p class="text-sm text-gray-600 mb-4">Please ask the recipient to sign below:</p>
                                    
                                    <div class="border-2 border-dashed border-gray-200 rounded-2xl p-2 mb-4">
                                        <canvas id="signature-{{ $shipment->id }}" class="w-full h-40 bg-gray-50 rounded-xl"></canvas>
                                    </div>

                                    <form action="{{ route('courier.attempt', $shipment) }}" method="POST" id="form-{{ $shipment->id }}">
                                        @csrf
                                        <input type="hidden" name="status" value="success">
                                        <input type="hidden" name="signature" :value="signaturePad ? signaturePad.toDataURL() : ''">
                                        
                                        <div class="flex space-x-2">
                                            <button type="button" @click="signaturePad.clear()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold py-3 rounded-xl transition">
                                                CLEAR
                                            </button>
                                            <button type="button" @click="open = false" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold py-3 rounded-xl transition">
                                                CANCEL
                                            </button>
                                            <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-3 rounded-xl transition">
                                                CONFIRM
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="text-gray-400 mb-4">
                                <svg class="w-16 h-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">No Active Shipments</h3>
                            <p class="text-sm text-gray-500">You don't have any assigned shipments at the moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    @endpush
</x-app-layout>
