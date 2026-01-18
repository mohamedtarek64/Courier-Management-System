<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Complaint Details') }} #{{ $complaint->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Complaint Details -->
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white p-6 shadow sm:rounded-lg">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-xl font-black text-gray-900">{{ $complaint->subject }}</h3>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ $complaint->category }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase 
                                @if($complaint->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($complaint->status == 'in_progress') bg-blue-100 text-blue-800
                                @elseif($complaint->status == 'resolved') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ str_replace('_', ' ', $complaint->status) }}
                            </span>
                        </div>
                        
                        <div class="prose prose-sm max-w-none text-gray-600 bg-gray-50 p-4 rounded-xl mb-6">
                            {{ $complaint->description }}
                        </div>

                        <div class="grid grid-cols-2 gap-6 text-sm">
                            <div>
                                <h4 class="font-bold text-gray-400 uppercase text-[10px] tracking-widest mb-1">Customer</h4>
                                <p class="font-medium">{{ $complaint->customer->name }}</p>
                                <p class="text-xs text-gray-500">{{ $complaint->customer->phone }}</p>
                            </div>
                            @if($complaint->shipment)
                                <div>
                                    <h4 class="font-bold text-gray-400 uppercase text-[10px] tracking-widest mb-1">Related Shipment</h4>
                                    <a href="{{ route('shipments.show', $complaint->shipment) }}" class="font-mono font-bold text-indigo-600 hover:underline">
                                        {{ $complaint->shipment->tracking_number }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($complaint->status == 'resolved' || $complaint->status == 'closed')
                        <div class="bg-green-50 p-6 border border-green-100 shadow sm:rounded-lg">
                            <h3 class="text-sm font-bold text-green-800 uppercase tracking-widest mb-4">Resolution Info</h3>
                            <div class="text-sm text-green-700 mb-4">
                                {{ $complaint->resolution_notes }}
                            </div>
                            <div class="flex justify-between items-center text-[10px] text-green-600 font-bold uppercase">
                                <span>Resolved by: {{ $complaint->resolvedBy->name ?? 'System' }}</span>
                                <span>On: {{ $complaint->resolved_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Action Sidebar -->
                <div class="space-y-6">
                    <div class="bg-white p-6 shadow sm:rounded-lg">
                        <h3 class="text-sm font-bold text-gray-900 border-b pb-3 mb-4 uppercase tracking-widest">Update Progress</h3>
                        <form action="{{ route('complaints.update', $complaint) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            
                            <div>
                                <x-input-label for="status" :value="__('Change Status')" />
                                <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                    <option value="pending" {{ $complaint->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $complaint->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="resolved" {{ $complaint->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="closed" {{ $complaint->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>

                            <div>
                                <x-input-label for="resolution_notes" :value="__('Resolution/Internal Notes')" />
                                <textarea id="resolution_notes" name="resolution_notes" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">{{ $complaint->resolution_notes }}</textarea>
                            </div>

                            <x-primary-button class="w-full justify-center">Save Changes</x-primary-button>
                        </form>
                    </div>

                    <div class="bg-gray-50 p-4 border rounded-xl text-center">
                        <p class="text-[10px] text-gray-400 font-bold uppercase mb-1">Created At</p>
                        <p class="text-xs font-medium">{{ $complaint->created_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
