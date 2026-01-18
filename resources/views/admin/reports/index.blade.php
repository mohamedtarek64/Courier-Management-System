<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">
                {{ __('Performance Analytics') }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('reports.export_pdf') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-slate-50 transition shadow-sm">
                    Export PDF
                </a>
                <a href="{{ route('reports.export_excel') }}" class="px-6 py-3 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                    Export Excel
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Top Chart Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Daily Volume & Revenue -->
            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                <h3 class="text-sm font-black text-slate-400 mb-8 uppercase tracking-[0.2em]">Operational Growth</h3>
                <div style="height: 350px;">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>

            <!-- Status Distribution -->
            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                <h3 class="text-sm font-black text-slate-400 mb-8 uppercase tracking-[0.2em]">Regional Status Flow</h3>
                <div style="height: 350px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Courier Performance Table -->
        <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Top Performing Couriers</h3>
                <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-full">Top 5 Leaders</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Personnel</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Deliveries</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Quality Score</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Commission</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($courierPerformance as $performance)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-8 py-6 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-sm">
                                            {{ substr($performance->assignedCourier->name ?? '?', 0, 1) }}
                                        </div>
                                        <div class="text-sm font-black text-slate-800">{{ $performance->assignedCourier->name ?? 'Redacted User' }}</div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="text-sm font-black text-indigo-600">{{ $performance->delivered_count }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="w-full bg-slate-100 rounded-full h-2 max-w-[120px] mx-auto overflow-hidden">
                                        <div class="bg-emerald-500 h-2 rounded-full" style="width: 85%"></div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right whitespace-nowrap">
                                    <span class="text-sm font-black text-slate-900">{{ number_format($performance->delivered_count * 10, 2) }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase ml-1">L.E</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Set Chart Defaults
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.plugins.legend.labels.usePointStyle = true;

        // Growth Chart
        const growthCtx = document.getElementById('growthChart').getContext('2d');
        const gradientIndigo = growthCtx.createLinearGradient(0, 0, 0, 400);
        gradientIndigo.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
        gradientIndigo.addColorStop(1, 'rgba(79, 70, 229, 0)');

        new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dailyStats->pluck('date')) !!},
                datasets: [{
                    label: 'Efficiency',
                    data: {!! json_encode($dailyStats->pluck('shipments')) !!},
                    borderColor: '#4f46e5',
                    backgroundColor: gradientIndigo,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#4f46e5',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { display: false }, border: { display: false } },
                    x: { grid: { display: false }, border: { display: false } }
                }
            }
        });

        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($statusDistribution->pluck('status')) !!},
                datasets: [{
                    data: {!! json_encode($statusDistribution->pluck('count')) !!},
                    backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#f43f5e', '#fed7aa', '#818cf8'],
                    hoverOffset: 20,
                    borderRadius: 10,
                    borderWidth: 8,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20, font: { weight: 'bold', size: 10 } } }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
