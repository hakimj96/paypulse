<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PayPulse - Monitor your APIs, websites, and services with real-time uptime monitoring. Get instant alerts when things go wrong.">

    <title>PayPulse - API & Website Uptime Monitoring</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .gradient-text {
            background: linear-gradient(135deg, #2563eb 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-gradient {
            background: linear-gradient(180deg, #ffffff 0%, #f0f9ff 30%, #dbeafe 70%, #eff6ff 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-gradient::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 20%, rgba(37, 99, 235, 0.08) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(16, 185, 129, 0.08) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-20px, -20px) rotate(5deg); }
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }
        .animate-fade-in-delay {
            animation: fadeIn 0.8s ease-out 0.2s forwards;
            opacity: 0;
        }
        .animate-fade-in-delay-2 {
            animation: fadeIn 0.8s ease-out 0.4s forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dashboard-preview {
            animation: slideUp 1s ease-out 0.5s forwards;
            opacity: 0;
            transform: translateY(40px);
        }
        @keyframes slideUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .glow-primary {
            box-shadow: 0 0 60px rgba(37, 99, 235, 0.3);
        }
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
        }
        .pattern-dots {
            background-image: radial-gradient(rgba(37, 99, 235, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="font-sans antialiased bg-white text-gray-900 overflow-x-hidden">
    {{-- Navigation --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-xl border-b border-gray-100/50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <svg class="h-8 w-8 text-primary-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="text-xl font-bold text-gray-900">PayPulse</span>
                </div>

                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('features') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Features</a>
                    <a href="#how-it-works" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">How it Works</a>
                    <a href="{{ route('pricing') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Pricing</a>
                    <a href="{{ route('login') }}?redirect=docs" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Docs</a>
                </div>

                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Sign in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-colors">
                            Start Free Trial
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="hero-gradient pt-32 pb-20 lg:pt-40 lg:pb-32 min-h-screen flex items-center">
        {{-- Decorative blobs --}}
        <div class="blob bg-primary-400/30 w-96 h-96 -top-48 -left-48 absolute"></div>
        <div class="blob bg-green-400/20 w-80 h-80 top-1/3 -right-40 absolute"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <div class="animate-fade-in inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur rounded-full text-primary-700 text-sm font-medium mb-8 shadow-sm border border-primary-100">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    Trusted by 500+ companies worldwide
                </div>

                <h1 class="animate-fade-in-delay text-4xl sm:text-5xl lg:text-7xl font-extrabold tracking-tight mb-8 leading-tight">
                    Know When Your
                    <span class="gradient-text block sm:inline">APIs Go Down</span>
                    <span class="block mt-2">Before Your Customers Do</span>
                </h1>

                <p class="animate-fade-in-delay-2 text-xl lg:text-2xl text-gray-600 mb-12 max-w-3xl mx-auto leading-relaxed">
                    Real-time monitoring for APIs, websites, and services. Get instant alerts via Slack, Email, or SMS when something breaks.
                </p>

                <div class="animate-fade-in-delay-2 flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="group inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-600/30 hover:shadow-xl hover:shadow-primary-600/40 hover:scale-105">
                        Start Free 14-Day Trial
                        <svg class="ml-2 h-5 w-5 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#how-it-works" class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-gray-700 bg-white/80 backdrop-blur rounded-xl hover:bg-white transition-all border border-gray-200 hover:border-gray-300 hover:shadow-lg">
                        See How It Works
                    </a>
                </div>

                <p class="mt-8 text-sm text-gray-500 flex items-center justify-center gap-4">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        No credit card
                    </span>
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        Cancel anytime
                    </span>
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        5 min setup
                    </span>
                </p>
            </div>

            {{-- Dashboard Preview --}}
            <div class="mt-20 relative dashboard-preview">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary-500/20 via-purple-500/20 to-green-500/20 rounded-3xl blur-2xl opacity-60"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent z-10 pointer-events-none"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl border border-gray-200/80 overflow-hidden max-w-5xl mx-auto glow-primary">
                    <div class="bg-gray-100 px-4 py-3 flex items-center gap-2 border-b border-gray-200">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                        </div>
                        <div class="flex-1 text-center">
                            <div class="inline-flex items-center gap-2 px-4 py-1 bg-white rounded-md text-xs text-gray-500">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                app.paypulse.io/dashboard
                            </div>
                        </div>
                    </div>
                    <div class="p-6 bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-white rounded-xl p-4 shadow-sm">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-500">Total Monitors</span>
                                    <span class="text-green-600 text-xs font-medium">+12%</span>
                                </div>
                                <p class="text-2xl font-bold">24</p>
                            </div>
                            <div class="bg-white rounded-xl p-4 shadow-sm">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-500">Avg. Uptime</span>
                                    <span class="text-green-600 text-xs font-medium">99.98%</span>
                                </div>
                                <p class="text-2xl font-bold text-green-600">99.98%</p>
                            </div>
                            <div class="bg-white rounded-xl p-4 shadow-sm">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-500">Avg. Response</span>
                                    <span class="text-green-600 text-xs font-medium">-8ms</span>
                                </div>
                                <p class="text-2xl font-bold">142ms</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <h3 class="font-semibold text-gray-900">Active Monitors</h3>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <div class="px-4 py-3 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                                        <span class="font-medium">Production API</span>
                                    </div>
                                    <span class="text-sm text-gray-500">124ms</span>
                                </div>
                                <div class="px-4 py-3 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                                        <span class="font-medium">Payment Gateway</span>
                                    </div>
                                    <span class="text-sm text-gray-500">89ms</span>
                                </div>
                                <div class="px-4 py-3 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2.5 h-2.5 rounded-full bg-yellow-500"></span>
                                        <span class="font-medium">CDN Endpoint</span>
                                    </div>
                                    <span class="text-sm text-yellow-600">312ms</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trusted By --}}
    <section class="py-16 bg-white border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-sm font-medium text-gray-400 uppercase tracking-wider mb-10">Trusted by engineering teams at</p>
            <div class="flex flex-wrap justify-center items-center gap-x-16 gap-y-8">
                <span class="text-2xl font-bold text-gray-300 hover:text-gray-400 transition-colors cursor-default">TechCorp</span>
                <span class="text-2xl font-bold text-gray-300 hover:text-gray-400 transition-colors cursor-default">StartupX</span>
                <span class="text-2xl font-bold text-gray-300 hover:text-gray-400 transition-colors cursor-default">CloudBase</span>
                <span class="text-2xl font-bold text-gray-300 hover:text-gray-400 transition-colors cursor-default">DevOps.io</span>
                <span class="text-2xl font-bold text-gray-300 hover:text-gray-400 transition-colors cursor-default">APIFirst</span>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="py-24 lg:py-32 relative overflow-hidden">
        <div class="absolute inset-0 pattern-dots opacity-50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="inline-block px-4 py-1 bg-primary-100 text-primary-700 text-sm font-semibold rounded-full mb-4">Features</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">Everything You Need to Stay Online</h2>
                <p class="text-lg lg:text-xl text-gray-600">Comprehensive monitoring tools to ensure your services are always available.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Feature 1 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">HTTP(S) Monitoring</h3>
                    <p class="text-gray-600">Monitor websites, APIs, and web services. Check response codes, content, and SSL certificates.</p>
                </div>

                {{-- Feature 2 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Instant Alerts</h3>
                    <p class="text-gray-600">Get notified via Email, Slack, Telegram, or Webhooks the moment something goes wrong.</p>
                </div>

                {{-- Feature 3 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Detailed Analytics</h3>
                    <p class="text-gray-600">Track response times, uptime percentages, and performance trends over time.</p>
                </div>

                {{-- Feature 4 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">SSL Monitoring</h3>
                    <p class="text-gray-600">Get alerts before your SSL certificates expire. Never face an unexpected security warning.</p>
                </div>

                {{-- Feature 5 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Status Pages</h3>
                    <p class="text-gray-600">Create beautiful public status pages to keep your customers informed about your service status.</p>
                </div>

                {{-- Feature 6 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Incident Management</h3>
                    <p class="text-gray-600">Track and manage incidents with detailed timelines, post-mortems, and team collaboration.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section id="how-it-works" class="py-24 lg:py-32 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="inline-block px-4 py-1 bg-green-100 text-green-700 text-sm font-semibold rounded-full mb-4">How It Works</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">Get Started in Minutes</h2>
                <p class="text-lg lg:text-xl text-gray-600">Simple setup, powerful monitoring. Start monitoring your services in under 5 minutes.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                {{-- Connection line --}}
                <div class="hidden md:block absolute top-8 left-1/4 right-1/4 h-0.5 bg-gradient-to-r from-primary-200 via-primary-400 to-primary-200"></div>

                <div class="text-center relative">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center mx-auto mb-8 text-white text-2xl font-bold shadow-lg shadow-primary-500/30 relative z-10">1</div>
                    <h3 class="text-xl font-bold mb-4">Create Your Account</h3>
                    <p class="text-gray-600 leading-relaxed">Sign up for free and get access to all features during your 14-day trial.</p>
                </div>

                <div class="text-center relative">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center mx-auto mb-8 text-white text-2xl font-bold shadow-lg shadow-primary-500/30 relative z-10">2</div>
                    <h3 class="text-xl font-bold mb-4">Add Your Monitors</h3>
                    <p class="text-gray-600 leading-relaxed">Enter the URLs or endpoints you want to monitor. Configure check intervals and alert rules.</p>
                </div>

                <div class="text-center relative">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center mx-auto mb-8 text-white text-2xl font-bold shadow-lg shadow-primary-500/30 relative z-10">3</div>
                    <h3 class="text-xl font-bold mb-4">Get Alerted</h3>
                    <p class="text-gray-600 leading-relaxed">Receive instant notifications when issues are detected. Respond faster, resolve quicker.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="py-24 lg:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-block px-4 py-1 bg-orange-100 text-orange-700 text-sm font-semibold rounded-full mb-4">Testimonials</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">Loved by Developers Worldwide</h2>
                <p class="text-lg lg:text-xl text-gray-600">See what our customers have to say about PayPulse.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Testimonial 1 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">"PayPulse has completely transformed how we handle uptime monitoring. The instant Slack alerts have saved us countless hours of debugging. Highly recommended!"</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center text-white font-bold">
                            SJ
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Sarah Johnson</p>
                            <p class="text-sm text-gray-500">CTO at TechStart</p>
                        </div>
                    </div>
                </div>

                {{-- Testimonial 2 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">"We switched from a competitor and the difference is night and day. The status pages are beautiful, the analytics are comprehensive, and the pricing is fair."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-700 rounded-full flex items-center justify-center text-white font-bold">
                            MC
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Michael Chen</p>
                            <p class="text-sm text-gray-500">Lead DevOps at CloudScale</p>
                        </div>
                    </div>
                </div>

                {{-- Testimonial 3 --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">"The incident management features are exactly what we needed. Being able to track, acknowledge, and resolve incidents with full timelines has improved our MTTR significantly."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-700 rounded-full flex items-center justify-center text-white font-bold">
                            EP
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Emily Park</p>
                            <p class="text-sm text-gray-500">SRE Manager at FinanceHub</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Pricing Preview --}}
    <section id="pricing" class="py-24 lg:py-32 bg-gradient-to-b from-white via-gray-50/50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="inline-block px-4 py-1 bg-purple-100 text-purple-700 text-sm font-semibold rounded-full mb-4">Pricing</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">Simple, Transparent Pricing</h2>
                <p class="text-lg lg:text-xl text-gray-600">Choose the plan that fits your needs. All plans include a 14-day free trial.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                {{-- Starter --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Starter</h3>
                    <p class="text-gray-500 text-sm mb-6">For individuals and small projects</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">$0</span>
                        <span class="text-gray-500">/month</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            5 monitors
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            5-minute check interval
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Email alerts
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            1 status page
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 text-center font-semibold text-primary-600 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors">
                        Get Started Free
                    </a>
                </div>

                {{-- Pro --}}
                <div class="card-hover bg-primary-600 rounded-2xl p-8 text-white relative">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                        <span class="px-4 py-1 bg-primary-800 text-white text-xs font-semibold rounded-full">Most Popular</span>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Pro</h3>
                    <p class="text-primary-100 text-sm mb-6">For growing teams and businesses</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">$29</span>
                        <span class="text-primary-200">/month</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-primary-200 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            50 monitors
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-primary-200 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            1-minute check interval
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-primary-200 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            All alert channels
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-primary-200 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            5 team members
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-primary-200 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            5 status pages
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 text-center font-semibold text-primary-600 bg-white rounded-lg hover:bg-gray-50 transition-colors">
                        Start Free Trial
                    </a>
                </div>

                {{-- Enterprise --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Enterprise</h3>
                    <p class="text-gray-500 text-sm mb-6">For large organizations</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">$99</span>
                        <span class="text-gray-500">/month</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Unlimited monitors
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            30-second check interval
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Priority support
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Unlimited team members
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            SLA guarantee
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 text-center font-semibold text-primary-600 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors">
                        Start Free Trial
                    </a>
                </div>
            </div>

            <p class="text-center mt-8">
                <a href="{{ route('pricing') }}" class="text-primary-600 font-medium hover:underline">View full pricing details &rarr;</a>
            </p>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-24 lg:py-32 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 relative overflow-hidden">
        {{-- Decorative elements --}}
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-white rounded-full translate-x-1/3 translate-y-1/3"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Stop Worrying About Downtime?</h2>
            <p class="text-xl lg:text-2xl text-primary-100 mb-12 max-w-2xl mx-auto">Join thousands of developers who trust PayPulse to keep their services online.</p>
            <a href="{{ route('register') }}" class="group inline-flex items-center justify-center px-10 py-5 text-lg font-semibold text-primary-600 bg-white rounded-xl hover:bg-gray-50 transition-all shadow-xl hover:shadow-2xl hover:scale-105">
                Start Your Free Trial Today
                <svg class="ml-2 h-5 w-5 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
            <p class="mt-6 text-primary-200 text-sm">No credit card required. 14-day free trial.</p>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-400 pt-20 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8 mb-16">
                {{-- Brand column --}}
                <div class="col-span-2 md:col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="h-8 w-8 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span class="text-white text-xl font-bold">PayPulse</span>
                    </div>
                    <p class="text-sm text-gray-500 leading-relaxed">Monitor your APIs, websites, and services with real-time uptime monitoring.</p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">Product</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('features') }}" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-white transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Integrations</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">API Docs</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Company</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">About</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Careers</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Resources</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">User Guide</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Status</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Changelog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Legal</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Cookie Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">GDPR</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-500">&copy; {{ date('Y') }} PayPulse. All rights reserved.</p>
                <div class="flex items-center gap-6">
                    {{-- Social links --}}
                    <a href="#" class="text-gray-500 hover:text-white transition-colors">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-white transition-colors">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-white transition-colors">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
