<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Shipment Details') }}: {{ $shipment->tracking_number }}
            </h2>
                <div class="flex flex-col items-end">
                    <div class="mb-2">
                        {!! $shipment->barcode_svg !!}
                    </div>
                    <a href="{{ route('shipments.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">Back to List</a>
                </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Status & Tracking -->
            <div class="bg-white p-6 shadow sm:rounded-lg flex justify-between items-center">
                <div>
                    <span class="text-gray-500 uppercase text-xs font-bold tracking-wider">Current Status</span>
                    <div class="mt-1 flex items-center">
                        <span class="px-3 py-1 rounded-full text-sm font-bold 
                            @if($shipment->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($shipment->status == 'assigned') bg-blue-100 text-blue-800
                            @elseif($shipment->status == 'delivered') bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ strtoupper($shipment->status) }}
                        </span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-gray-500 uppercase text-xs font-bold tracking-wider">Created On</span>
                    <div class="text-lg font-medium">{{ $shipment->created_at->format('M d, Y H:i') }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Left Details -->
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium border-b pb-2 mb-4">Recipient Information</h3>
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $shipment->recipient_name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $shipment->recipient_phone }}</dd>
                                </div>
                                <div class="md:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $shipment->recipient_address }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Zone</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $shipment->recipientZone->name ?? 'N/A' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium border-b pb-2 mb-4">Tracking History</h3>
                            <div class="flow-root">
                                <ul role="list" class="-mb-8">
                                    @foreach ($shipment->statusHistory as $history)
                                        <li>
                                            <div class="relative pb-8">
                                                @if (!$loop->last)
                                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                                @endif
                                                <div class="relative flex space-x-3">
                                                    <div>
                                                        <span class="h-8 w-8 rounded-full bg-gray-400 flex items-center justify-center ring-8 ring-white">
                                                            <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                        <div>
                                                            <p class="text-sm text-gray-500 font-bold">{{ ucfirst($history->status) }}</p>
                                                            <p class="text-xs text-gray-400">{{ $history->notes }}</p>
                                                        </div>
                                                        <div class="text-right text-xs whitespace-nowrap text-gray-500">
                                                            <time datetime="{{ $history->timestamp }}">{{ $history->timestamp }}</time>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Details -->
                <div class="space-y-6">
                    <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium border-b pb-2 mb-4">Financial Summary</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Shipping Cost:</span>
                                    <span class="font-medium">{{ number_format($shipment->shipping_cost, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">COD Fee:</span>
                                    <span class="font-medium">{{ number_format($shipment->cod_fee, 2) }}</span>
                                </div>
                                @if($shipment->payment_method == 'cod')
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">COD Amount:</span>
                                        <span class="font-medium text-indigo-600">{{ number_format($shipment->cod_amount, 2) }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between text-lg font-bold border-t pt-2 mt-2">
                                    <span>Total:</span>
                                    <span>{{ number_format($shipment->total_amount, 2) }}</span>
                                </div>
                                <div class="text-xs text-center text-gray-400 mt-2 uppercase">
                                    Payment: {{ $shipment->payment_method }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium border-b pb-2 mb-4">Assignment</h3>
                            @if($shipment->assignedCourier)
                                <div class="flex items-center space-x-3">
                                    <div class="bg-gray-100 p-2 rounded-full">
                                        <svg class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium">{{ $shipment->assignedCourier->name }}</div>
                                        <div class="text-xs text-gray-500">Courier assigned</div>
                                    </div>
                                </div>
                            @endif

                            @php
                                $successAttempt = $shipment->deliveryAttempts->where('status', 'success')->first();
                            @endphp

                            @if($successAttempt && $successAttempt->signature)
                                <div class="mt-6 border-t pt-4">
                                    <h4 class="text-xs font-black uppercase text-gray-400 tracking-widest mb-3">Proof of Delivery</h4>
                                    <div class="bg-gray-50 p-4 rounded-2xl border-2 border-dashed border-gray-100">
                                        <img src="{{ $successAttempt->signature }}" alt="Signature" class="max-w-full h-auto mx-auto grayscale hover:grayscale-0 transition-all duration-500">
                                        <div class="mt-2 text-[10px] text-gray-400 text-center uppercase font-bold tracking-widest">
                                            Signed on {{ $successAttempt->attempt_date->format('M d, Y H:i') }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(!$shipment->assignedCourier)
                                <p class="text-sm text-gray-500 mb-4">No courier assigned yet.</p>
                                <form action="{{ route('shipments.assign', $shipment) }}" method="POST">
                                    @csrf
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Assign Courier</label>
                                    <select name="courier_id" class="w-full text-sm border-gray-300 rounded-md shadow-sm mb-3">
                                        <option value="">Choose...</option>
                                        @foreach(\App\Models\User::role('courier')->get() as $courier)
                                            <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-primary-button class="w-full justify-center">Assign Now</x-primary-button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
