<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Shipment;

new class extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function with()
    {
        $query = Shipment::with('customer')
            ->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('tracking_number', 'like', '%' . $this->search . '%')
                  ->orWhere('recipient_name', 'like', '%' . $this->search . '%')
                  ->orWhereHas('customer', function($q2) {
                      $q2->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return [
            'shipments' => $query->paginate(10),
        ];
    }
};
?>

<div>
    <div class="mb-8 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div class="md:col-span-2">
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Search Directory</label>
            <div class="relative group">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Tracking #, Client, or Recipient..." 
                       class="w-full bg-white border-0 ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 rounded-2xl py-4 pl-12 pr-4 text-sm font-medium transition-all shadow-sm group-hover:shadow-md">
                <div class="absolute left-4 top-4 text-slate-300 group-hover:text-indigo-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
            </div>
        </div>

        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Status Filter</label>
            <select wire:model.live="status" class="w-full bg-white border-0 ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 rounded-2xl py-4 px-4 text-sm font-bold text-slate-600 shadow-sm appearance-none">
                <option value="">All Lifecycle Stages</option>
                <option value="pending">Pending Pickup</option>
                <option value="assigned">Assigned Courier</option>
                <option value="out_for_delivery">Out for Delivery</option>
                <option value="delivered">Successfully Delivered</option>
                <option value="failed">Failed Delivery</option>
            </select>
        </div>

        <a href="{{ route('shipments.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black text-[10px] uppercase tracking-[0.2em] py-[1.2rem] px-8 rounded-2xl shadow-lg shadow-indigo-100 flex items-center justify-center transition-all hover:-translate-y-0.5 active:scale-95">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
            Create Shipment
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Reference</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Core Info</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Lifecycle</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Value</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse ($shipments as $shipment)
                    <tr class="hover:bg-slate-50/30 transition-colors group">
                        <td class="px-8 py-6">
                            <span class="text-xs font-black text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-lg tracking-wider font-mono uppercase">{{ $shipment->tracking_number }}</span>
                            <div class="mt-2 text-[9px] font-bold text-slate-300 uppercase tracking-widest">{{ $shipment->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-2 h-10 bg-slate-100 rounded-full"></div>
                                <div>
                                    <div class="text-sm font-black text-slate-800">{{ $shipment->customer->name }}</div>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                        <span class="text-xs font-bold text-slate-500">{{ $shipment->recipient_name }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-amber-50 text-amber-600 ring-amber-100',
                                    'assigned' => 'bg-blue-50 text-blue-600 ring-blue-100',
                                    'out_for_delivery' => 'bg-indigo-50 text-indigo-600 ring-indigo-100',
                                    'delivered' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
                                    'failed' => 'bg-rose-50 text-rose-600 ring-rose-100',
                                ];
                            @endphp
                            <span class="px-4 py-2 text-[9px] font-black uppercase tracking-widest rounded-xl ring-1 {{ $statusColors[$shipment->status] ?? 'bg-slate-50 text-slate-600 ring-slate-100' }}">
                                {{ str_replace('_', ' ', $shipment->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="text-sm font-black text-slate-900">{{ number_format($shipment->shipping_cost, 2) }}</div>
                            <div class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">L.E Fee</div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity translate-x-2 group-hover:translate-x-0 transition-transform">
                                <a href="{{ route('shipments.show', $shipment) }}" class="p-3 bg-white hover:bg-indigo-600 text-slate-400 hover:text-white rounded-xl shadow-sm ring-1 ring-slate-100 transition-all">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </a>
                                <a href="{{ route('shipments.edit', $shipment) }}" class="p-3 bg-white hover:bg-amber-500 text-slate-400 hover:text-white rounded-xl shadow-sm ring-1 ring-slate-100 transition-all">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-32 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center text-slate-200 mb-6">
                                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                </div>
                                <h4 class="text-xl font-black text-slate-800 tracking-tight">Zero Records Found</h4>
                                <p class="text-sm font-medium text-slate-400 mt-2">Try adjusting your filters or search criteria.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $shipments->links() }}
    </div>
</div>