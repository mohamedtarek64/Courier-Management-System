<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter uppercase mb-1">
                    {{ __('Issue Tracking') }}
                </h2>
                <p class="text-xs font-bold text-slate-400 tracking-widest uppercase">Monitor and resolve customer concerns and operational disputes</p>
            </div>
            <a href="{{ route('complaints.create') }}" class="inline-flex items-center px-6 py-3 bg-rose-600 border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-rose-700 shadow-xl shadow-rose-100 transition active:scale-95">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                {{ __('Open New Ticket') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl shadow-slate-100 sm:rounded-[2rem] border border-slate-100">
                <div class="p-8 text-slate-900">
                    <div class="overflow-x-auto rounded-3xl border border-slate-50">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Reference</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Identified Partner</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Core Problem</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Priority & Status</th>
                                    <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-50">
                                @forelse ($complaints as $complaint)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <span class="text-xs font-black text-slate-400 font-mono tracking-wider">#{{ str_pad($complaint->id, 5, '0', STR_PAD_LEFT) }}</span>
                                            <div class="text-[9px] font-bold text-slate-300 uppercase tracking-tight mt-1">{{ $complaint->created_at->format('M d, Y') }}</div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 font-black text-[10px] mr-3">
                                                    {{ substr($complaint->customer->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-slate-900">{{ $complaint->customer->name }}</div>
                                                    <div class="text-[10px] text-slate-400 font-bold uppercase">{{ $complaint->customer->phone }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-sm font-bold text-slate-800 line-clamp-1">{{ $complaint->subject }}</div>
                                            <div class="text-[10px] text-indigo-600 font-black uppercase tracking-tighter mt-0.5">{{ $complaint->category }}</div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            @php
                                                $statusClasses = [
                                                    'pending' => 'bg-amber-50 text-amber-600 ring-amber-100',
                                                    'in_progress' => 'bg-blue-50 text-blue-600 ring-blue-100',
                                                    'resolved' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
                                                    'closed' => 'bg-slate-50 text-slate-400 ring-slate-100',
                                                ];
                                            @endphp
                                            <span class="px-3 py-1.5 text-[9px] font-black uppercase tracking-widest rounded-lg ring-1 {{ $statusClasses[$complaint->status] ?? 'bg-slate-50 text-slate-600 ring-slate-100' }}">
                                                {{ str_replace('_', ' ', $complaint->status) }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap text-right">
                                            <a href="{{ route('complaints.show', $complaint) }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-200 rounded-xl text-[10px] font-black text-slate-600 uppercase tracking-widest hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition shadow-sm active:scale-95">
                                                Review Ticket
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-8 py-20 text-center">
                                            <div class="mb-4">
                                                <svg class="w-16 h-16 mx-auto text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-slate-900 mb-1 tracking-tight">System clear</h3>
                                            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest leading-relaxed">No open complaints or operational tickets found in the queue.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 px-4">
                        {{ $complaints->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
