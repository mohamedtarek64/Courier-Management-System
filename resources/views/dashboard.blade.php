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
                    <!-- Total Shipments -->
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition relative overflow-hidden group">
                        <div class="relative z-10">
                            <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Total Shipments</div>
                            <div class="text-3xl font-black text-indigo-600 tracking-tighter">{{ $totalShipments }}</div>
                        </div>
                        <div class="absolute -right-6 -bottom-6 text-gray-200 group-hover:text-indigo-100 group-hover:scale-110 transition-all duration-300">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z" /><path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd" /></svg>
                        </div>
                    </div>

                    <!-- Monthly Revenue -->
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition relative overflow-hidden group">
                        <div class="relative z-10">
                            <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Monthly Revenue</div>
                            <div class="text-3xl font-black text-indigo-600 tracking-tighter">{{ number_format($monthlyRevenue, 2) }} <span class="text-xs text-gray-400">L.E</span></div>
                        </div>
                        <div class="absolute -right-6 -bottom-6 text-gray-200 group-hover:text-indigo-100 group-hover:scale-110 transition-all duration-300">
                             <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" /></svg>
                        </div>
                    </div>

                    <!-- Delivery Rate -->
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition relative overflow-hidden group">
                        <div class="relative z-10">
                            <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Delivery Rate</div>
                            <div class="text-3xl font-black text-green-600 tracking-tighter">{{ $deliveryRate }}<span class="text-sm">%</span></div>
                        </div>
                         <div class="absolute -right-6 -bottom-6 text-gray-200 group-hover:text-green-100 group-hover:scale-110 transition-all duration-300">
                             <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        </div>
                    </div>

                    <!-- Open Complaints -->
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition relative overflow-hidden group">
                        <div class="relative z-10">
                            <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Open Complaints</div>
                            <div class="text-3xl font-black text-red-600 tracking-tighter">{{ $openComplaints }}</div>
                        </div>
                         <div class="absolute -right-6 -bottom-6 text-gray-200 group-hover:text-red-100 group-hover:scale-110 transition-all duration-300">
                             <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                        </div>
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
