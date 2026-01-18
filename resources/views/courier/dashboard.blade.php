<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Courier Dashboard') }}
            </h2>
            <div class="flex items-center space-x-4">
                <div class="text-sm text-gray-500">
                    Delivered Today: <span class="font-bold text-green-600">{{ $deliveredCount }}</span>
                </div>
                <a href="{{ route('courier.scan') }}" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2m4-4H8m4 4h2m-6 0h-2m4-4H8m11 0h1M5 8h1m11 0h1M5 8h1m11 0h1M5 8h1M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" /></svg>
                    SCAN BARCODE
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Assigned Shipments</h3>

                    @if (session('success'))
                        <div class="mb-4 text-sm font-medium text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($assignedShipments as $shipment)
                            <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow bg-gray-50">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-xs font-bold text-indigo-600 tracking-widest uppercase">{{ $shipment->tracking_number }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $shipment->status == 'out_for_delivery' ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ str_replace('_', ' ', $shipment->status) }}
                                    </span>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="text-sm font-bold">{{ $shipment->recipient_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $shipment->recipient_phone }}</div>
                                    <div class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $shipment->recipient_address }}</div>
                                    <div class="text-[10px] text-gray-400 mt-1">{{ $shipment->recipientZone->name }}</div>
                                </div>

                                <div class="flex flex-col space-y-2 mt-auto">
                                    @if($shipment->status == 'assigned')
                                        <form action="{{ route('courier.update_status', $shipment) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="out_for_delivery">
                                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2 rounded shadow transition">
                                                START DELIVERY
                                            </button>
                                        </form>
                                    @else
                                            <div x-data="{ open: false, signaturePad: null }">
                                                <button @click="open = true; $nextTick(() => { 
                                                    const canvas = document.getElementById('signature-{{ $shipment->id }}');
                                                    signaturePad = new SignaturePad(canvas);
                                                })" type="button" class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-2 rounded shadow transition text-center">
                                                    DELIVERED
                                                </button>

                                                <!-- Signature Modal -->
                                                <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-cloak>
                                                    <div class="bg-white rounded-3xl p-8 max-w-sm w-full shadow-2xl">
                                                        <div class="mb-4">
                                                            <h4 class="text-sm font-black uppercase tracking-widest text-gray-900">Recipient Signature</h4>
                                                            <p class="text-[10px] text-gray-400">Please sign below to confirm delivery</p>
                                                        </div>
                                                        
                                                        <div class="border-2 border-dashed border-gray-100 rounded-2xl mb-4 bg-gray-50 overflow-hidden">
                                                            <canvas id="signature-{{ $shipment->id }}" class="w-full h-40 touch-none"></canvas>
                                                        </div>

                                                        <form action="{{ route('courier.attempt', $shipment) }}" method="POST" id="form-{{ $shipment->id }}">
                                                            @csrf
                                                            <input type="hidden" name="status" value="success">
                                                            <input type="hidden" name="signature" :value="signaturePad ? signaturePad.toDataURL() : ''">
                                                            
                                                            <div class="grid grid-cols-2 gap-4">
                                                                <button type="button" @click="signaturePad.clear()" class="py-3 px-4 border border-gray-100 rounded-xl text-[10px] font-bold text-gray-400 uppercase tracking-widest hover:bg-gray-50 transition">
                                                                    Clear
                                                                </button>
                                                                <button type="submit" class="py-3 px-4 bg-indigo-600 rounded-xl text-[10px] font-bold text-white uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
                                                                    Confirm
                                                                </button>
                                                            </div>
                                                            <button type="button" @click="open = false" class="w-full mt-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest hover:text-gray-600 transition">
                                                                Cancel
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <div x-data="{ open: false }">
                                                <button @click="open = !open" type="button" class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 rounded shadow transition">
                                                    FAILED
                                                </button>
                                                <div x-show="open" class="absolute z-10 mt-2 w-48 bg-white border rounded shadow-lg p-2">
                                                    <form action="{{ route('courier.attempt', $shipment) }}" method="POST">
                                                        @csrf
                                                        <select name="status" class="text-[10px] w-full border-gray-300 rounded mb-2">
                                                            <option value="customer_not_available">Not Available</option>
                                                            <option value="wrong_address">Wrong Address</option>
                                                            <option value="refused">Refused</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                        <button type="submit" class="w-full bg-gray-800 text-white text-[10px] py-1 rounded">SUBMIT</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-8 text-gray-500 border-2 border-dashed rounded-lg">
                                No shipments assigned to you at the moment.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
@endpush
</x-app-layout>
