<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-100 mb-6">
                    <h3 class="text-xl font-black uppercase tracking-tighter">System Statistics</h3>
                </div>

                <div class="px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Total Shipments</div>
                        <div class="text-3xl font-black text-indigo-600 tracking-tighter">{{ $totalShipments }}</div>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Monthly Revenue</div>
                        <div class="text-3xl font-black text-indigo-600 tracking-tighter">{{ number_format($monthlyRevenue, 2) }} L.E</div>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Delivery Rate</div>
                        <div class="text-3xl font-black text-green-600 tracking-tighter">{{ $deliveryRate }}%</div>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Open Complaints</div>
                        <div class="text-3xl font-black text-red-600 tracking-tighter">{{ $openComplaints }}</div>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-black uppercase tracking-widest text-xs text-gray-400 mb-4">Recent Activity</h4>
                        <div class="space-y-3">
                            @foreach($recentActivity as $activity)
                                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl text-sm">
                                    <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                    <span class="font-bold text-gray-600">User #{{ $activity->user_id }}</span>
                                    <span class="text-gray-400 uppercase text-[10px] font-black">{{ str_replace('_', ' ', $activity->activity) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="bg-indigo-600 rounded-[2rem] p-8 text-white relative overflow-hidden shadow-2xl">
                        <div class="relative z-10">
                            <h4 class="text-2xl font-black tracking-tighter mb-2">Ready to scale?</h4>
                            <p class="text-indigo-100 text-sm mb-6">Manage your couriers and zones more effectively.</p>
                            <a href="{{ route('shipments.create') }}" class="inline-block px-6 py-3 bg-white text-indigo-600 rounded-xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-indigo-50 transition">NEW SHIPMENT</a>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
