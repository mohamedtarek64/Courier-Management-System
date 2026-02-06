<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session('rtl') ? 'rtl' : 'ltr' }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SwiftFlow | End-to-End Logistics Solution</title>
        
        <!-- Fonts: Plus Jakarta Sans for a modern, clean professional look -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200..800&display=swap" rel="stylesheet">
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { 
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: #fafafa;
            }
            .text-balance { text-wrap: balance; }
            .bg-grid {
                background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
                background-size: 40px 40px;
            }
            .shadow-soft {
                box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.04), 0 4px 12px -4px rgba(0, 0, 0, 0.02);
            }
            .tracking-input-shadow:focus-within {
                box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            }
        </style>
    </head>
    <body class="antialiased text-slate-900 bg-white">
        <!-- Header -->
        <header class="fixed top-0 w-full z-50 bg-white/70 backdrop-blur-md border-b border-slate-100">
            <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-slate-900">SwiftFlow</span>
                </div>
                
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition">Features</a>
                    <a href="#network" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition">Network</a>
                    <a href="{{ route('toggle.rtl') }}" class="text-[10px] font-black uppercase tracking-widest px-3 py-1 bg-slate-100 rounded-lg text-slate-500 hover:bg-indigo-600 hover:text-white transition">
                        {{ session('rtl') ? 'LTR Mode' : 'RTL Mode' }}
                    </a>
                </nav>

                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-slate-900">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-600">Log in</a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition active:scale-95">Get Started</a>
                        @endauth
                    @endif
                </div>
            </div>
        </header>

        <main>
            <!-- Hero & Tracking Section -->
            <section class="relative pt-40 pb-32 overflow-hidden bg-grid">
                <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
                    <div class="inline-flex items-center space-x-2 px-3 py-1 bg-indigo-50 border border-indigo-100 rounded-full text-indigo-600 mb-8">
                        <span class="text-[10px] font-bold uppercase tracking-widest">Simplified Logistics v2.0</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-slate-900 mb-8 text-balance max-w-4xl mx-auto leading-[1.1]">
                        Reliable shipping for <span class="text-indigo-600">modern business.</span>
                    </h1>
                    
                    <p class="text-lg text-slate-500 max-w-2xl mx-auto mb-12 leading-relaxed">
                        The end-to-end management platform for courier operations. Track parcels in real-time, automate billing, and manage your entire fleet in one clean interface.
                    </p>

                    <!-- Advanced Tracking Widget -->
                    <div class="max-w-2xl mx-auto mb-20 relative">
                        <div class="absolute -inset-4 bg-gradient-to-r from-indigo-500/10 to-purple-500/10 rounded-[3rem] blur-2xl"></div>
                        <form action="{{ route('tracking.show') }}" method="GET" class="relative bg-white/80 backdrop-blur-xl p-2 rounded-[2rem] shadow-2xl shadow-indigo-100/50 border border-white/50 flex flex-col md:flex-row items-stretch tracking-input-shadow transition-all hover:scale-[1.01]">
                            <div class="flex-1 flex items-center px-6 py-4">
                                <svg class="w-5 h-5 text-indigo-400 mr-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                <input type="text" name="tracking_number" required placeholder="Enter tracking number (e.g. SHP-2024-XXXX)" class="w-full border-none bg-transparent focus:ring-0 text-slate-800 font-bold placeholder:text-slate-300">
                            </div>
                            <button type="submit" class="bg-indigo-600 text-white px-10 py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-[0.2em] hover:bg-indigo-700 transition shadow-xl shadow-indigo-200 m-1 active:scale-95">
                                Track Live
                            </button>
                        </form>
                        <p class="mt-4 text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em] flex items-center justify-center">
                            <span class="w-1 h-1 bg-emerald-500 rounded-full mr-2"></span>
                            Systems Operational • Real-time Updates Enabled
                        </p>
                    </div>

                    <!-- Client Trust Icons -->
                    <div class="flex flex-wrap justify-center items-center gap-12 grayscale opacity-30">
                        <!-- Simulated Logo Icons -->
                        <div class="flex items-center space-x-2"><div class="w-6 h-6 bg-slate-400 rounded-full"></div><span class="font-bold">LogiCorp</span></div>
                        <div class="flex items-center space-x-2"><div class="w-6 h-6 bg-slate-400 rounded-md"></div><span class="font-bold">FastShip</span></div>
                        <div class="flex items-center space-x-2"><div class="w-6 h-6 bg-slate-400 rounded-lg"></div><span class="font-bold">ExpressWay</span></div>
                        <div class="flex items-center space-x-2"><div class="w-6 h-6 bg-slate-400"></div><span class="font-bold">GlobalFlow</span></div>
                    </div>
                </div>

                <!-- Abstract Visual Background -->
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full pointer-events-none opacity-40">
                    <div class="absolute top-[20%] left-[10%] w-72 h-72 bg-indigo-100 rounded-full blur-[100px]"></div>
                    <div class="absolute bottom-[20%] right-[10%] w-96 h-96 bg-slate-100 rounded-full blur-[120px]"></div>
                </div>
            </section>

            <!-- Features Grid -->
            <section id="features" class="py-32 bg-slate-50">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="text-center mb-20">
                        <h2 class="text-3xl font-bold text-slate-900 mb-4 tracking-tight">Built for modern operations</h2>
                        <p class="text-slate-500 max-w-xl mx-auto">Everything you need to run a high-performance logistics network without the complexity.</p>
                    </div>

                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="bg-white p-10 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                            <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-8 border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-4">Fleet Management</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">Assign couriers, manage zones, and monitor delivery status in real-time across your entire network.</p>
                        </div>

                        <div class="bg-white p-10 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                            <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-8 border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" /></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-4">Automated Billing</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">Generate monthly corporate invoices and manage COD settlements automatically. Zero paperwork needed.</p>
                        </div>

                        <div class="bg-white p-10 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                            <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-8 border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-4">Customer Support</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">Integrated complaint management and real-time shipment notifications keep your customers informed and happy.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="bg-white border-t border-slate-100 py-20">
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12">
                <div class="col-span-2">
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">S</div>
                        <span class="text-lg font-bold tracking-tight text-slate-900">SwiftFlow</span>
                    </div>
                    <p class="text-slate-400 text-sm max-w-sm mb-6 leading-relaxed">SwiftFlow is an enterprise logistics operating system designed to simplify complex shipping operations for businesses of all sizes.</p>
                    <div class="flex space-x-4">
                        <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center text-slate-400 group hover:bg-slate-100 hover:text-indigo-600 transition-colors pointer-events-none cursor-default">
                           <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 mb-6 uppercase tracking-widest">Resources</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li><a href="#" class="hover:text-indigo-600 transition">API Documentation</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Privacy Policy</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 mb-6 uppercase tracking-widest">Company</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li><a href="#" class="hover:text-indigo-600 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Careers</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="max-w-7xl mx-auto px-6 pt-20 mt-20 border-t border-slate-50 text-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.5em]">© 2026 SwiftFlow Logistics. Engineering the future of delivery.</p>
            </div>
        </footer>
    </body>
</html>
