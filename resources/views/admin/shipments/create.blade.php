<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Shipment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('shipments.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Left Column: Customer & Recipient -->
                            <div class="md:col-span-2 space-y-6">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-lg font-medium mb-4">Customer Details</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="customer_id" :value="__('Select Customer')" />
                                            <select id="customer_id" name="customer_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="">Select Customer</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                        {{ $customer->name }} ({{ $customer->phone }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
                                        </div>
                                        <div>
                                            <x-input-label for="branch_id" :value="__('Origin Branch')" />
                                            <select id="branch_id" name="branch_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="">Select Branch</option>
                                                @foreach ($branches as $branch)
                                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                                        {{ $branch->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <x-input-error :messages="$errors->get('branch_id')" class="mt-2" />
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-lg font-medium mb-4">Recipient Details</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="md:col-span-2">
                                            <x-input-label for="recipient_name" :value="__('Recipient Name')" />
                                            <x-text-input id="recipient_name" class="block mt-1 w-full" type="text" name="recipient_name" :value="old('recipient_name')" required />
                                            <x-input-error :messages="$errors->get('recipient_name')" class="mt-2" />
                                        </div>
                                        <div>
                                            <x-input-label for="recipient_phone" :value="__('Recipient Phone')" />
                                            <x-text-input id="recipient_phone" class="block mt-1 w-full" type="text" name="recipient_phone" :value="old('recipient_phone')" required />
                                            <x-input-error :messages="$errors->get('recipient_phone')" class="mt-2" />
                                        </div>
                                        <div>
                                            <x-input-label for="recipient_zone_id" :value="__('Destination Zone')" />
                                            <select id="recipient_zone_id" name="recipient_zone_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="">Select Zone</option>
                                                @foreach ($zones as $zone)
                                                    <option value="{{ $zone->id }}" {{ old('recipient_zone_id') == $zone->id ? 'selected' : '' }}>
                                                        {{ $zone->name }} ({{ $zone->city }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <x-input-error :messages="$errors->get('recipient_zone_id')" class="mt-2" />
                                        </div>
                                        <div class="md:col-span-2">
                                            <x-input-label for="recipient_address" :value="__('Address')" />
                                            <textarea id="recipient_address" name="recipient_address" rows="2" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('recipient_address') }}</textarea>
                                            <x-input-error :messages="$errors->get('recipient_address')" class="mt-2" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Shipment Info -->
                            <div class="space-y-6">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-lg font-medium mb-4">Shipment Details</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <x-input-label for="shipment_type" :value="__('Shipment Type')" />
                                            <select id="shipment_type" name="shipment_type" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="standard">Standard</option>
                                                <option value="express">Express</option>
                                                <option value="same_day">Same Day</option>
                                            </select>
                                        </div>
                                        <div>
                                            <x-input-label for="content_type" :value="__('Content Type')" />
                                            <select id="content_type" name="content_type" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="standard">Standard</option>
                                                <option value="documents">Documents</option>
                                                <option value="fragile">Fragile</option>
                                                <option value="valuable">Valuable</option>
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <x-input-label for="weight" :value="__('Weight (kg)')" />
                                                <x-text-input id="weight" class="block mt-1 w-full" type="number" step="0.1" name="weight" :value="old('weight', 1.0)" required />
                                            </div>
                                            <div>
                                                <x-input-label for="declared_value" :value="__('Value')" />
                                                <x-text-input id="declared_value" class="block mt-1 w-full" type="number" name="declared_value" :value="old('declared_value', 0)" required />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-lg font-medium mb-4">Payment Info</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <x-input-label for="payment_method" :value="__('Method')" />
                                            <select id="payment_method" name="payment_method" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="prepaid">Prepaid</option>
                                                <option value="cod">Cash on Delivery (COD)</option>
                                            </select>
                                        </div>
                                        <div id="cod_amount_container" class="hidden">
                                            <x-input-label for="cod_amount" :value="__('COD Amount')" />
                                            <x-text-input id="cod_amount" class="block mt-1 w-full" type="number" name="cod_amount" :value="old('cod_amount', 0)" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6 pt-6 border-t">
                            <a href="{{ route('shipments.index') }}" class="mr-4 text-sm text-gray-600 underline hover:text-gray-900">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Calculate & Create Shipment') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('payment_method').addEventListener('change', function() {
            const container = document.getElementById('cod_amount_container');
            if (this.value === 'cod') {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
