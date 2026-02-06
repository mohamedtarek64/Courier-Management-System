<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter uppercase mb-1">
                    {{ __('Operations Ledger') }}
                </h2>
                <p class="text-xs font-bold text-slate-400 tracking-widest uppercase">Comprehensive audit trail of all system activities and administrative actions</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl shadow-slate-100 sm:rounded-[2rem] border border-slate-100">
                <div class="p-8">
                    <div class="overflow-x-auto rounded-3xl border border-slate-50">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Operator</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Activity Event</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Target Entity</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Chronology</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($logs as $log)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-black text-xs mr-4">
                                                    {{ substr($log->user->name ?? 'S', 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-slate-900">{{ $log->user->name ?? 'System Process' }}</div>
                                                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-tight">{{ $log->ip_address }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            @php
                                                $activityColors = [
                                                    'created' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
                                                    'updated' => 'bg-indigo-50 text-indigo-600 ring-indigo-100',
                                                    'deleted' => 'bg-rose-50 text-rose-600 ring-rose-100',
                                                    'login' => 'bg-amber-50 text-amber-600 ring-amber-100',
                                                    'logout' => 'bg-slate-50 text-slate-500 ring-slate-100',
                                                ];
                                            @endphp
                                            <span class="px-3 py-1.5 text-[9px] font-black uppercase tracking-widest rounded-lg ring-1 {{ $activityColors[strtolower($log->activity)] ?? 'bg-slate-50 text-slate-600 ring-slate-100' }}">
                                                {{ str_replace('_', ' ', $log->activity) }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="flex flex-col">
                                                <div class="text-sm font-bold text-slate-700 tracking-tight">{{ class_basename($log->model_type) }}</div>
                                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Reference ID: #{{ $log->model_id }}</div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="text-sm font-bold text-slate-900">{{ $log->created_at->format('H:i:s') }}</div>
                                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $log->created_at->diffForHumans() }}</div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-8 py-20 text-center">
                                            <div class="mb-4 text-slate-200">
                                                <svg class="w-16 h-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-slate-900 mb-1 tracking-tight">No events recorded</h3>
                                            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest leading-relaxed">System activity history is currently empty.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-8 px-4">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
