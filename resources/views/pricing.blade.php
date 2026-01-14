<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PayPulse pricing - Simple, transparent pricing for API and website monitoring. Start free, scale as you grow.">

    <title>Pricing - PayPulse</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="font-sans antialiased bg-white text-gray-900">
    {{-- Navigation --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-lg border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <svg class="h-8 w-8 text-primary-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="text-xl font-bold text-gray-900">PayPulse</span>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}#features" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Features</a>
                    <a href="{{ route('home') }}#how-it-works" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">How it Works</a>
                    <a href="{{ route('pricing') }}" class="text-sm font-medium text-primary-600">Pricing</a>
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

    {{-- Header --}}
    <section class="pt-32 pb-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4">Simple, Transparent Pricing</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Start free, scale as you grow. No hidden fees, no surprises.</p>
        </div>
    </section>

    {{-- Pricing Toggle --}}
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Billing Toggle --}}
            <div class="flex justify-center mb-12" x-data="{ annual: true }">
                <div class="inline-flex items-center gap-4 p-1 bg-gray-100 rounded-lg">
                    <button @click="annual = false" :class="!annual ? 'bg-white shadow-sm' : ''" class="px-4 py-2 text-sm font-medium rounded-md transition-all">Monthly</button>
                    <button @click="annual = true" :class="annual ? 'bg-white shadow-sm' : ''" class="px-4 py-2 text-sm font-medium rounded-md transition-all">
                        Annual
                        <span class="ml-1 text-xs text-green-600 font-semibold">Save 20%</span>
                    </button>
                </div>
            </div>

            {{-- Pricing Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto" x-data="{ annual: true }">
                {{-- Starter --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-200 flex flex-col">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Starter</h3>
                        <p class="text-gray-500 text-sm">Perfect for individuals and hobby projects</p>
                    </div>
                    <div class="mb-6">
                        <span class="text-5xl font-bold">$0</span>
                        <span class="text-gray-500">/month</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-6">Free forever</p>

                    <ul class="space-y-4 mb-8 flex-grow">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">5 monitors</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">5-minute check interval</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">Email notifications</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">1 status page</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">7-day data retention</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">Community support</span>
                        </li>
                    </ul>

                    <a href="{{ route('register') }}" class="block w-full py-3 text-center font-semibold text-primary-600 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors">
                        Get Started Free
                    </a>
                </div>

                {{-- Pro --}}
                <div class="card-hover bg-primary-600 rounded-2xl p-8 text-white flex flex-col relative">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                        <span class="px-4 py-1 bg-primary-800 text-white text-xs font-semibold rounded-full">Most Popular</span>
                    </div>
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-2">Pro</h3>
                        <p class="text-primary-100 text-sm">For growing teams and businesses</p>
                    </div>
                    <div class="mb-6" x-data="{ annual: true }">
                        <span class="text-5xl font-bold" x-text="annual ? '$23' : '$29'">$23</span>
                        <span class="text-primary-200">/month</span>
                    </div>
                    <p class="text-sm text-primary-200 mb-6" x-data="{ annual: true }" x-text="annual ? 'Billed annually ($276/year)' : 'Billed monthly'">Billed annually ($276/year)</p>

                    <ul class="space-y-4 mb-8 flex-grow">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">50 monitors</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">1-minute check interval</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">All notification channels</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">5 team members</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">5 status pages</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">90-day data retention</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">SSL certificate monitoring</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">Priority email support</span>
                        </li>
                    </ul>

                    <a href="{{ route('register') }}" class="block w-full py-3 text-center font-semibold text-primary-600 bg-white rounded-lg hover:bg-gray-50 transition-colors">
                        Start 14-Day Free Trial
                    </a>
                </div>

                {{-- Enterprise --}}
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-200 flex flex-col">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Enterprise</h3>
                        <p class="text-gray-500 text-sm">For large organizations with custom needs</p>
                    </div>
                    <div class="mb-6" x-data="{ annual: true }">
                        <span class="text-5xl font-bold" x-text="annual ? '$79' : '$99'">$79</span>
                        <span class="text-gray-500">/month</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-6" x-data="{ annual: true }" x-text="annual ? 'Billed annually ($948/year)' : 'Billed monthly'">Billed annually ($948/year)</p>

                    <ul class="space-y-4 mb-8 flex-grow">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">Unlimited monitors</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">30-second check interval</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">Unlimited team members</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">Unlimited status pages</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">1-year data retention</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">Custom domain for status pages</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">API access</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">99.9% SLA guarantee</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm">Dedicated support</span>
                        </li>
                    </ul>

                    <a href="{{ route('register') }}" class="block w-full py-3 text-center font-semibold text-primary-600 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors">
                        Start 14-Day Free Trial
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Feature Comparison --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-center mb-12">Compare Plans</h2>

            <div class="overflow-x-auto">
                <table class="w-full max-w-5xl mx-auto">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-4 px-4 font-semibold text-gray-900">Feature</th>
                            <th class="text-center py-4 px-4 font-semibold text-gray-900">Starter</th>
                            <th class="text-center py-4 px-4 font-semibold text-primary-600">Pro</th>
                            <th class="text-center py-4 px-4 font-semibold text-gray-900">Enterprise</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="py-4 px-4 text-gray-600">Monitors</td>
                            <td class="py-4 px-4 text-center">5</td>
                            <td class="py-4 px-4 text-center font-medium">50</td>
                            <td class="py-4 px-4 text-center">Unlimited</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 text-gray-600">Check Interval</td>
                            <td class="py-4 px-4 text-center">5 min</td>
                            <td class="py-4 px-4 text-center font-medium">1 min</td>
                            <td class="py-4 px-4 text-center">30 sec</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 text-gray-600">Team Members</td>
                            <td class="py-4 px-4 text-center">1</td>
                            <td class="py-4 px-4 text-center font-medium">5</td>
                            <td class="py-4 px-4 text-center">Unlimited</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 text-gray-600">Status Pages</td>
                            <td class="py-4 px-4 text-center">1</td>
                            <td class="py-4 px-4 text-center font-medium">5</td>
                            <td class="py-4 px-4 text-center">Unlimited</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 text-gray-600">Data Retention</td>
                            <td class="py-4 px-4 text-center">7 days</td>
                            <td class="py-4 px-4 text-center font-medium">90 days</td>
                            <td class="py-4 px-4 text-center">1 year</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 text-gray-600">SSL Monitoring</td>
                            <td class="py-4 px-4 text-center text-gray-400">-</td>
                            <td class="py-4 px-4 text-center">
                                <svg class="w-5 h-5 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <svg class="w-5 h-5 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 text-gray-600">Slack/Telegram Alerts</td>
                            <td class="py-4 px-4 text-center text-gray-400">-</td>
                            <td class="py-4 px-4 text-center">
                                <svg class="w-5 h-5 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <svg class="w-5 h-5 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 text-gray-600">API Access</td>
                            <td class="py-4 px-4 text-center text-gray-400">-</td>
                            <td class="py-4 px-4 text-center text-gray-400">-</td>
                            <td class="py-4 px-4 text-center">
                                <svg class="w-5 h-5 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 text-gray-600">SLA Guarantee</td>
                            <td class="py-4 px-4 text-center text-gray-400">-</td>
                            <td class="py-4 px-4 text-center text-gray-400">-</td>
                            <td class="py-4 px-4 text-center">99.9%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-center mb-12">Frequently Asked Questions</h2>

            <div class="space-y-6" x-data="{ open: null }">
                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 1 ? null : 1" class="w-full px-6 py-4 text-left flex items-center justify-between">
                        <span class="font-medium">Can I change plans later?</span>
                        <svg class="w-5 h-5 transition-transform" :class="open === 1 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open === 1" x-collapse class="px-6 pb-4 text-gray-600">
                        Yes! You can upgrade or downgrade your plan at any time. When upgrading, you'll be charged a prorated amount for the remainder of your billing cycle. When downgrading, the new rate will take effect at your next billing date.
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 2 ? null : 2" class="w-full px-6 py-4 text-left flex items-center justify-between">
                        <span class="font-medium">What happens after my trial ends?</span>
                        <svg class="w-5 h-5 transition-transform" :class="open === 2 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open === 2" x-collapse class="px-6 pb-4 text-gray-600">
                        After your 14-day trial ends, you'll be automatically moved to the Starter plan (free) unless you've added a payment method and selected a paid plan. Your monitors and data will be preserved.
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 3 ? null : 3" class="w-full px-6 py-4 text-left flex items-center justify-between">
                        <span class="font-medium">Do you offer refunds?</span>
                        <svg class="w-5 h-5 transition-transform" :class="open === 3 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open === 3" x-collapse class="px-6 pb-4 text-gray-600">
                        Yes, we offer a 30-day money-back guarantee on all paid plans. If you're not satisfied, contact our support team within 30 days of your purchase for a full refund.
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 4 ? null : 4" class="w-full px-6 py-4 text-left flex items-center justify-between">
                        <span class="font-medium">What payment methods do you accept?</span>
                        <svg class="w-5 h-5 transition-transform" :class="open === 4 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open === 4" x-collapse class="px-6 pb-4 text-gray-600">
                        We accept all major credit cards (Visa, Mastercard, American Express) through our secure payment processor, Stripe. For Enterprise plans, we also offer invoicing and bank transfers.
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 5 ? null : 5" class="w-full px-6 py-4 text-left flex items-center justify-between">
                        <span class="font-medium">Is there a discount for non-profits?</span>
                        <svg class="w-5 h-5 transition-transform" :class="open === 5 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open === 5" x-collapse class="px-6 pb-4 text-gray-600">
                        Yes! We offer a 50% discount for registered non-profit organizations and open-source projects. Contact our support team with proof of your non-profit status to apply.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 bg-primary-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Start Monitoring Today</h2>
            <p class="text-xl text-primary-100 mb-8">Join thousands of developers who trust PayPulse to keep their services online.</p>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-primary-600 bg-white rounded-xl hover:bg-gray-50 transition-all">
                Start Your Free Trial
            </a>
            <p class="mt-4 text-sm text-primary-200">No credit card required. 14-day free trial.</p>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center gap-2 mb-4 md:mb-0">
                    <svg class="h-6 w-6 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="text-white font-bold">PayPulse</span>
                </div>
                <p class="text-sm">&copy; {{ date('Y') }} PayPulse. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
