<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Complaints Management') }}
            </h2>
            <a href="{{ route('complaints.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition">
                + NEW COMPLAINT
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-sm">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="pb-3 px-2 font-bold text-gray-400 uppercase text-[10px] tracking-widest">ID</th>
                                <th class="pb-3 px-2 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Customer</th>
                                <th class="pb-3 px-2 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Subject</th>
                                <th class="pb-3 px-2 font-bold text-gray-400 uppercase text-[10px] tracking-widest">Status</th>
                                <th class="pb-3 px-2 font-bold text-gray-400 uppercase text-[10px] tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaints as $complaint)
                                <tr class="border-b last:border-0 hover:bg-gray-50">
                                    <td class="py-4 px-2 font-mono text-gray-400">#{{ $complaint->id }}</td>
                                    <td class="py-4 px-2">
                                        <div class="font-bold text-gray-900">{{ $complaint->customer->name }}</div>
                                        <div class="text-[10px] text-gray-400">{{ $complaint->customer->phone }}</div>
                                    </td>
                                    <td class="py-4 px-2">
                                        <div class="font-medium text-gray-800">{{ $complaint->subject }}</div>
                                        <div class="text-[10px] text-gray-400 capitalize">{{ $complaint->category }}</div>
                                    </td>
                                    <td class="py-4 px-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase 
                                            @if($complaint->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($complaint->status == 'in_progress') bg-blue-100 text-blue-800
                                            @elseif($complaint->status == 'resolved') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ str_replace('_', ' ', $complaint->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-2 text-right">
                                        <a href="{{ route('complaints.show', $complaint) }}" class="text-indigo-600 font-bold text-xs hover:underline">VIEW & RESOLVE</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $complaints->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
