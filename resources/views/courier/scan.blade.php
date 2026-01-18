<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Scan Barcode') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div id="reader" style="width: 100%; max-width: 600px; margin: 0 auto;" class="rounded-xl overflow-hidden shadow-lg"></div>
                    
                    <div id="result" class="mt-8 text-center hidden">
                        <div class="bg-indigo-50 border border-indigo-100 p-6 rounded-2xl">
                            <p class="text-xs font-black text-indigo-400 uppercase tracking-widest mb-1">Scanned Code</p>
                            <p id="scanned-code" class="text-2xl font-black text-indigo-900 mb-4"></p>
                            <form action="{{ route('tracking.show') }}" method="GET">
                                <input type="hidden" name="tracking_number" id="tracking_input">
                                <x-primary-button>View Shipment Details</x-primary-button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        function onScanSuccess(decodedText, decodedResult) {
            // Stop scanning once found
            html5QrcodeScanner.clear();
            
            document.getElementById('result').classList.remove('hidden');
            document.getElementById('scanned-code').innerText = decodedText;
            document.getElementById('tracking_input').value = decodedText;
            
            // Auto redirect after a short delay for better UX
            setTimeout(() => {
                document.querySelector('#result form').submit();
            }, 1000);
        }

        function onScanFailure(error) {
            // handle scan failure, usually better to ignore and keep scanning
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { 
                fps: 10, 
                qrbox: {width: 250, height: 150},
                showTorchButtonIfSupported: true,
                supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
            },
            /* verbose= */ false
        );
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>
    @endpush
</x-app-layout>
