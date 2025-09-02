@extends('layouts.app')
<link href="{{ asset('assets/css/scmcss.css') }}" rel="stylesheet">
@section('content')
<style>
    html {
        scroll-behavior: smooth;
    }   
    body {
        font-family: 'Montserrat', sans-serif;
        margin: 0;
        padding: 0;
    }
</style>

<section class="scm-section">
    <div class="scm-overlay" style="z-index:-2"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Hero Content -->
                <div class="space-y-8">
                    <div class="space-y-4 wow fadeInDown">
                        <h1 class="text-4xl lg:text-6xl font-bold text-text-primary leading-tight text-white">
                            Healthcare Heroes
                            <span class="text-primary text-white">Enabled</span>
                        </h1>
                        <p class="text-xl text-text-secondary max-w-lg text-white">
                            Mission-critical supply chain management ensuring medical professionals never face shortages during critical moments.
                        </p>
                    </div>

                    <!-- Quick Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 wow fadeInUp">
                        <button class="bg-error text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-error-600 transition-colors duration-200 flex items-center justify-center space-x-3 shadow-md">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <span>Supply Request</span>
                        </button>
                        <button class="btn-primary text-lg px-8 py-4">
                            Access Portal
                        </button>
                    </div>

                    <!-- Quick Search -->
                    <div class="bg-white rounded-lg shadow-md p-6 border border-border wow fadeInUp">
                        <div class="flex items-center space-x-4">
                            <div class="flex-1">
                                <div class="relative">
                                    <input type="text" placeholder="Search medical supplies, equipment, pharmaceuticals..." class="form-input pl-12 text-lg" />
                                    <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <button class="btn-primary px-6 py-3">
                                Search
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Real-Time Dashboard Preview -->
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-border wow fadeInLeft">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-semibold text-text-primary">Supply Status Dashboard</h3>                            
                        </div>

                        <!-- Status Indicators -->
                        <!--div class="grid grid-cols-2 gap-4">
                            <div class="bg-secondary-50 rounded-lg p-4 border-l-4 border-secondary">
                                <div class="text-2xl font-bold text-secondary">98.7%</div>
                                <div class="text-sm text-text-secondary">Delivery Success</div>
                            </div>
                            <div class="bg-primary-50 rounded-lg p-4 border-l-4 border-primary">
                                <div class="text-2xl font-bold text-primary">2.3M</div>
                                <div class="text-sm text-text-secondary">Items Available</div>
                            </div>
                            <div class="bg-accent-50 rounded-lg p-4 border-l-4 border-accent">
                                <div class="text-2xl font-bold text-accent">$2.4M</div>
                                <div class="text-sm text-text-secondary">Cost Savings</div>
                            </div>
                            <div class="bg-warning-50 rounded-lg p-4 border-l-4 border-warning">
                                <div class="text-2xl font-bold text-warning">24/7</div>
                                <div class="text-sm text-text-secondary">Emergency Support</div>
                            </div>
                        </div-->

                        <!-- Emergency Alerts -->
                        <!--div class="bg-error-50 border border-error-200 rounded-lg p-4">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-error" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <div class="font-semibold text-error">No Critical Alerts</div>
                                    <div class="text-sm text-text-secondary">All supply chains operational</div>
                                </div>
                            </div>
                        </div-->
                    </div>
                </div>
            </div>
        </div>
</section>

 <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-text-primary mb-4">
                    Medical Mission Group Federation Supply Chain Management
                </h2>
                <p class="text-xl text-text-secondary max-w-3xl mx-auto">
                    Advanced capabilities designed for healthcare professionals who understand that supply chain reliability directly impacts patient outcomes.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Real-Time Inventory Tracking -->
                <div class="card group hover:shadow-lg cursor-pointer transition-all duration-300">
                    <div class="space-y-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center group-hover:bg-primary-200 transition-colors duration-300">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-text-primary">Real-Time Inventory</h3>
                        <p class="text-text-secondary">Live visibility into stock levels across all suppliers with predictive shortage alerts.</p>
                        <div class="bg-secondary-50 rounded-lg p-3 border-l-4 border-secondary">
                            <div class="text-sm font-medium text-secondary">Live Data Preview</div>
                            <div class="text-xs text-text-secondary mt-1">2,347,892 items tracked • Updated 30s ago</div>
                        </div>
                    </div>
                </div>

                <!-- Predictive Analytics -->
                <div class="card group hover:shadow-lg cursor-pointer transition-all duration-300">
                    <div class="space-y-4">
                        <div class="w-12 h-12 bg-accent-100 rounded-lg flex items-center justify-center group-hover:bg-accent-200 transition-colors duration-300">
                            <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-text-primary">Predictive Analytics</h3>
                        <p class="text-text-secondary">AI-powered demand forecasting and supply optimization for proactive procurement.</p>
                        <div class="bg-accent-50 rounded-lg p-3 border-l-4 border-accent">
                            <div class="text-sm font-medium text-accent">Forecast Accuracy</div>
                            <div class="text-xs text-text-secondary mt-1">94.2% accuracy • Next 30 days predicted</div>
                        </div>
                    </div>
                </div>

                <!-- Emergency Response -->
                <div class="card group hover:shadow-lg cursor-pointer transition-all duration-300">
                    <div class="space-y-4">
                        <div class="w-12 h-12 bg-error-100 rounded-lg flex items-center justify-center group-hover:bg-error-200 transition-colors duration-300">
                            <svg class="w-6 h-6 text-error" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-text-primary">Emergency Response</h3>
                        <p class="text-text-secondary">24/7 critical supply coordination with disaster relief and shortage management.</p>
                        <div class="bg-error-50 rounded-lg p-3 border-l-4 border-error">
                            <div class="text-sm font-medium text-error">Response Time</div>
                            <div class="text-xs text-text-secondary mt-1">< 15 minutes • 24/7 availability</div>
                        </div>
                    </div>
                </div>

                <!-- Quality Assurance -->
                <div class="card group hover:shadow-lg cursor-pointer transition-all duration-300">
                    <div class="space-y-4">
                        <div class="w-12 h-12 bg-secondary-100 rounded-lg flex items-center justify-center group-hover:bg-secondary-200 transition-colors duration-300">
                            <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-text-primary">Quality Assurance</h3>
                        <p class="text-text-secondary">Complete traceability with FDA compliance, batch tracking, and recall management.</p>
                        <div class="bg-secondary-50 rounded-lg p-3 border-l-4 border-secondary">
                            <div class="text-sm font-medium text-secondary">Compliance Rate</div>
                            <div class="text-xs text-text-secondary mt-1">100% FDA compliant • ISO certified</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Ticker -->
    <section class="bg-surface py-4 border-y border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-8 overflow-hidden">
                <div class="flex items-center space-x-2 text-secondary font-semibold">
                    
                </div>              
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-text-primary mb-2">MMG FED Supply Spotlight</h2>
                    <p class="text-text-secondary">High-demand medical supplies with real-time availability and emergency ordering.</p>
                </div>
                <a href="product_catalog_universe.html" class="btn-primary">View All Products</a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Product 1: N95 Masks -->
                <div class="card group hover:shadow-lg transition-all duration-300">
                    <div class="space-y-4">
                        <div class="aspect-w-16 aspect-h-9 bg-surface rounded-lg overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1584744982491-665216d95f8b?q=80&w=2940&auto=format&fit=crop&ixlib=rb-4.0.3" alt="N95 Protective Masks" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1584824486509-112e4181ff6b?q=80&w=2940&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'; this.onerror=null;" />
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-text-primary">FEDTRIX</h3>                            
                            </div>
                            <p class="text-text-secondary text-sm">NIOSH-approved N95 respirators with 95% filtration efficiency. FDA cleared for medical use.</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-text-primary">$2.45</span>
                                    <span class="text-text-secondary">/unit</span>
                                </div>
                                <div class="text-sm text-text-secondary">
                                    <span class="font-medium">50,000+</span> available
                                </div>
                            </div>
                            <button class="w-full bg-error text-white py-3 rounded-lg font-semibold hover:bg-error-600 transition-colors duration-200 bg-info">
                                 Order Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 2: IV Fluids -->
                <div class="card group hover:shadow-lg transition-all duration-300">
                    <div class="space-y-4">
                        <div class="aspect-w-16 aspect-h-9 bg-surface rounded-lg overflow-hidden">
                            <img src="https://images.pexels.com/photos/4386467/pexels-photo-4386467.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2" alt="IV Fluid Solutions" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1584824486509-112e4181ff6b?q=80&w=2940&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'; this.onerror=null;" />
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-text-primary">Normal Saline 0.9%</h3>
                            </div>
                            <p class="text-text-secondary text-sm">1000mL IV bags, sterile isotonic solution for fluid replacement and medication dilution.</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-text-primary">$3.89</span>
                                    <span class="text-text-secondary">/bag</span>
                                </div>
                                <div class="text-sm text-text-secondary">
                                    <span class="font-medium">2,400</span> available
                                </div>
                            </div>
                            <button class="w-full bg-error text-white py-3 rounded-lg font-semibold hover:bg-error-600 transition-colors duration-200 bg-info">
                                 Order Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 3: Surgical Gloves -->
                <div class="card group hover:shadow-lg transition-all duration-300">
                    <div class="space-y-4">
                        <div class="aspect-w-16 aspect-h-9 bg-surface rounded-lg overflow-hidden">
                            <img src="https://images.pixabay.com/photo/2020/04/29/07/54/coronavirus-5107715_1280.jpg" alt="Surgical Gloves" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1584824486509-112e4181ff6b?q=80&w=2940&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'; this.onerror=null;" />
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-text-primary">Nitrile Surgical Gloves</h3>
                            </div>
                            <p class="text-text-secondary text-sm">Powder-free, latex-free nitrile gloves. Size 7.5, sterile pairs for surgical procedures.</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-text-primary">$0.89</span>
                                    <span class="text-text-secondary">/pair</span>
                                </div>
                                <div class="text-sm text-text-secondary">
                                    <span class="font-medium">125,000+</span> available
                                </div>
                            </div>
                            <button class="w-full bg-error text-white py-3 rounded-lg font-semibold hover:bg-error-600 transition-colors duration-200 bg-info">
                                Order Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const elements = document.querySelectorAll(".clarify-text, .clarify-img");

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove("clarify-animate-out");
                    entry.target.classList.add("clarify-animate-in");
                } else {
                    entry.target.classList.remove("clarify-animate-in");
                    entry.target.classList.add("clarify-animate-out");
                }
            });
        }, { threshold: 0.2 });

        elements.forEach(el => observer.observe(el));

        // 👇 Force initial animation when page loads
        elements.forEach(el => {
            el.classList.add("clarify-animate-in");
        });
    });
</script>
@endsection
