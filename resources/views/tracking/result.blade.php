<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status: {{ $shipment->tracking_number }} - Courier CMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen p-4 md:p-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div>
                <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-1">TRACKING NUMBER</p>
                <h1 class="text-2xl font-black text-gray-900 font-mono">{{ $shipment->tracking_number }}</h1>
            </div>
            <div class="mt-4 md:mt-0 flex items-center space-x-3">
                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full uppercase tracking-tighter">
                    {{ str_replace('_', ' ', $shipment->status) }}
                </span>
                <a href="{{ route('tracking.index') }}" class="text-sm font-medium text-gray-500 hover:text-indigo-600">New Search</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Progress & History -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Visual Stepper -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-sm font-bold text-gray-900 mb-6 uppercase tracking-tight">Delivery Progress</h2>
                    
                    @php
                        $steps = [
                            'pending' => 'Ordered',
                            'picked_up' => 'Picked Up',
                            'out_for_delivery' => 'Out for Delivery',
                            'delivered' => 'Delivered'
                        ];
                        $statusOrder = array_keys($steps);
                        $currentStatusIndex = array_search($shipment->status, $statusOrder);
                        if ($currentStatusIndex === false) $currentStatusIndex = 0; // fallback
                    @endphp

                    <div class="relative">
                        <!-- Progress Line -->
                        <div class="absolute top-5 left-0 w-full h-1 bg-gray-100 rounded-full"></div>
                        <div class="absolute top-5 left-0 h-1 bg-indigo-500 rounded-full transition-all duration-700" 
                             style="width: {{ ($currentStatusIndex / (count($steps) - 1)) * 100 }}%"></div>
                        
                        <!-- Steps -->
                        <div class="relative flex justify-between">
                            @foreach ($steps as $key => $label)
                                @php
                                    $isPast = array_search($key, $statusOrder) <= $currentStatusIndex;
                                    $isCurrent = $key === $shipment->status;
                                @endphp
                                <div class="flex flex-col items-center">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center border-4 transition-colors duration-500 {{ $isPast ? 'bg-indigo-600 border-indigo-100' : 'bg-white border-gray-50' }}">
                                        @if($isPast)
                                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                            </svg>
                                        @endif
                                    </div>
                                    <p class="mt-3 text-[10px] font-bold uppercase tracking-tight {{ $isPast ? 'text-indigo-600' : 'text-gray-400' }}">{{ $label }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Detailed History -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-sm font-bold text-gray-900 mb-6 uppercase tracking-tight">Shipment Activity</h2>
                    <div class="space-y-6">
                        @foreach ($shipment->statusHistory()->orderBy('timestamp', 'desc')->get() as $history)
                            <div class="flex group">
                                <div class="flex flex-col items-center mr-4">
                                    <div class="w-2 h-2 rounded-full bg-indigo-500 group-first:w-3 group-first:h-3"></div>
                                    <div class="w-0.5 h-full bg-gray-100 group-last:bg-transparent mt-1"></div>
                                </div>
                                <div class="pb-6">
                                    <p class="text-xs font-bold text-gray-900 mb-0.5 uppercase tracking-tighter">{{ str_replace('_', ' ', $history->status) }}</p>
                                    <p class="text-[11px] text-gray-500 mb-1 leading-relaxed">{{ $history->notes }}</p>
                                    <p class="text-[10px] text-gray-400 font-medium">{{ \Carbon\Carbon::parse($history->timestamp)->format('M d, Y - h:i A') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Info Cards -->
            <div class="space-y-8">
                <!-- Delivery Info -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Delivery To</h2>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-400">Recipient</p>
                            <p class="text-sm font-bold text-gray-900">{{ $shipment->recipient_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Destination</p>
                            <p class="text-sm font-bold text-gray-900">{{ $shipment->recipientZone->name }}</p>
                        </div>
                    </div>
                </div>

                <!-- Financial Badge if COD -->
                @if($shipment->payment_method === 'cod')
                    <div class="bg-amber-50 p-6 rounded-2xl border border-amber-100">
                        <h2 class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-2">COD Information</h2>
                        <div class="flex justify-between items-baseline mb-4">
                            <p class="text-2xl font-black text-amber-900">{{ number_format($shipment->cod_amount, 2) }} <span class="text-xs font-normal">L.E</span></p>
                            @if($shipment->is_cod_collected)
                                <span class="text-[10px] font-bold text-green-600 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    COLLECTED
                                </span>
                            @else
                                <span class="text-[10px] font-bold text-amber-600">TO BE COLLECTED</span>
                            @endif
                        </div>
                        <p class="text-[10px] text-amber-700 leading-tight">Please have the exact amount ready upon delivery for a smoother experience.</p>
                    </div>
                @endif

                <!-- Support Card -->
                <div class="bg-indigo-600 p-6 rounded-2xl text-white shadow-xl shadow-indigo-100">
                    <h3 class="font-bold mb-2">Need Help?</h3>
                    <p class="text-xs text-indigo-100 mb-4 leading-relaxed">Contact our support if you have any questions about your shipment status.</p>
                    <a href="tel:19999" class="block w-full text-center py-2 bg-white text-indigo-600 rounded-xl text-xs font-black tracking-widest">CALL 19999</a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-12 mb-8">
            <p class="text-[10px] text-gray-400 font-bold tracking-widest uppercase">Courier Management System &copy; 2024</p>
        </div>
    </div>
</body>
</html>
