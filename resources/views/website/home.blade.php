<x-layouts.website :pageTitle="'VETFASS — Advanced Poultry Healthcare Solutions'">

    {{-- ═══════════════════════════════════════════════════════════════
         HERO SECTION — Premium Pharma Split Layout with Auto-Slide
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="relative bg-gradient-to-br from-navy-900 via-navy-800 to-brand-900 overflow-hidden min-h-[600px] lg:min-h-[700px]">
        {{-- Background decorations --}}
        <div class="absolute inset-0 opacity-20 pointer-events-none">
            <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-brand-500 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-brand-400 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/3"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative py-16 lg:py-0">
            <div class="grid lg:grid-cols-2 gap-12 items-center min-h-[600px] lg:min-h-[700px]">

                {{-- Left: Content --}}
                <div class="relative z-10">
                    <div class="inline-flex items-center px-4 py-2 bg-brand-500/15 border border-brand-400/25 rounded-full text-brand-300 text-xs font-semibold uppercase tracking-widest mb-6 animate-fade-in">
                        <span class="w-2 h-2 bg-brand-400 rounded-full mr-2 animate-pulse"></span>
                        Trusted Poultry Healthcare Partner
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-[3.5rem] xl:text-6xl font-extrabold leading-[1.1] text-white mb-6 animate-fade-in">
                        Advanced <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-brand-300">Poultry Healthcare</span><br>
                        Solutions
                    </h1>

                    <p class="text-lg text-gray-300/90 mb-10 leading-relaxed max-w-lg animate-fade-in" style="animation-delay:0.15s">
                        Improving Poultry Health, Performance and Farm Productivity Through Innovative Veterinary Products.
                    </p>

                    <div class="flex flex-wrap gap-4 animate-fade-in" style="animation-delay:0.3s">
                        <a href="{{ route('products.index') }}" class="group inline-flex items-center px-8 py-4 bg-brand-500 text-white font-semibold rounded-xl hover:bg-brand-600 transition-all duration-300 shadow-lg shadow-brand-500/25 hover:shadow-xl hover:shadow-brand-500/30 hover:scale-[1.02] active:scale-[0.98]">
                            Explore Products
                            <svg class="ml-2.5 w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('contact.index') }}" class="inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-xl border border-white/20 hover:bg-white/20 hover:border-white/30 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]">
                            Contact Us
                        </a>
                    </div>

                    {{-- Mini Stats --}}
                    <div class="flex items-center gap-8 mt-12 pt-8 border-t border-white/10 animate-fade-in" style="animation-delay:0.45s">
                        <div>
                            <div class="text-2xl font-extrabold text-white">15+</div>
                            <div class="text-xs text-gray-400 mt-0.5">Years Experience</div>
                        </div>
                        <div class="w-px h-10 bg-white/10"></div>
                        <div>
                            <div class="text-2xl font-extrabold text-white">50+</div>
                            <div class="text-xs text-gray-400 mt-0.5">Products</div>
                        </div>
                        <div class="w-px h-10 bg-white/10"></div>
                        <div>
                            <div class="text-2xl font-extrabold text-white">500+</div>
                            <div class="text-xs text-gray-400 mt-0.5">Happy Clients</div>
                        </div>
                    </div>
                </div>

                {{-- Right: Auto-Sliding Image Showcase --}}
                <div class="relative z-10 hidden lg:flex items-center justify-center">
                    <div class="relative w-full max-w-lg aspect-square">
                        {{-- Glow effect --}}
                        <div class="absolute inset-0 bg-brand-500/20 rounded-full blur-[60px] animate-pulse"></div>

                        {{-- Auto-sliding images --}}
                        <div id="heroSlider" class="relative w-full h-full rounded-3xl overflow-hidden shadow-2xl shadow-brand-900/50">
                            <img src="{{ asset('images/products/homepic.png') }}" alt="VETFASS Poultry Product 1"
                                 class="hero-slide absolute inset-0 w-full h-full object-cover opacity-100 transition-all duration-1000 ease-in-out"
                                 onerror="this.style.display='none'">
                            <img src="{{ asset('images/products/secondhomepic.png') }}" alt="VETFASS Poultry Product 2"
                                 class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-all duration-1000 ease-in-out"
                                 onerror="this.style.display='none'">
                                 <img src="{{ asset('images/products/homepic3.png') }}" alt="VETFASS Poultry Product 3"
     class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-all duration-1000 ease-in-out"
     onerror="this.style.display='none'">

<img src="{{ asset('images/products/homepic4.png') }}" alt="VETFASS Poultry Product 4"
     class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-all duration-1000 ease-in-out"
     onerror="this.style.display='none'">

<img src="{{ asset('images/products/homepic5.png') }}" alt="VETFASS Poultry Product 5"
     class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-all duration-1000 ease-in-out"
     onerror="this.style.display='none'">

<img src="{{ asset('images/products/homepic6.png') }}" alt="VETFASS Poultry Product 6"
     class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-all duration-1000 ease-in-out"
     onerror="this.style.display='none'">
                            {{-- Fallback if both images missing --}}
                            <div class="absolute inset-0 bg-gradient-to-br from-brand-400/20 to-brand-600/20 flex items-center justify-center">
                                <div class="text-center text-white/60">
                                    <svg class="w-24 h-24 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    <p class="text-sm font-medium">VETFASS Products</p>
                                </div>
                            </div>
                        </div>

                        {{-- Floating product badge --}}
                        <div class="absolute -bottom-4 -left-4 bg-white rounded-2xl px-5 py-3 shadow-xl shadow-brand-900/20 flex items-center space-x-3 animate-bounce" style="animation-duration:3s">
                            <div class="w-10 h-10 bg-brand-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        </div>
                            <div>
                                <div class="text-xs font-bold text-navy-900">Quality Certified</div>
                                <div class="text-[10px] text-gray-500">WHO-GMP Approved</div>
                            </div>
                        </div>

                        {{-- Floating product badge top-right --}}
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         STATISTICS BAR
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="bg-white border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-gray-100">
                <div class="py-6 lg:py-8 px-4 text-center group reveal">
                    <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-brand-500 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-navy-900">Premium Poultry Solutions</h3>
                    <p class="text-xs text-gray-500 mt-1">Science-backed formulas</p>
                </div>
                <div class="py-6 lg:py-8 px-4 text-center group reveal">
                    <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-brand-500 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-navy-900">Quality Assured Products</h3>
                    <p class="text-xs text-gray-500 mt-1">WHO-GMP certified</p>
                </div>
                <div class="py-6 lg:py-8 px-4 text-center group reveal">
                    <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-brand-500 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-navy-900">Veterinary Expertise</h3>
                    <p class="text-xs text-gray-500 mt-1">Expert R&D team</p>
                </div>
                <div class="py-6 lg:py-8 px-4 text-center group reveal">
                    <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-brand-500 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-navy-900">Trusted Farm Support</h3>
                    <p class="text-xs text-gray-500 mt-1">Pan-India distribution</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         PRODUCT CATEGORIES
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="section-padding bg-gray-50/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14 reveal">
                
                <span class="section-subtitle">Our Range</span>
                <h2 class="section-title mt-3">Product Categories</h2>
                <p class="text-gray-500 mt-3 max-w-xl mx-auto">Comprehensive poultry healthcare solutions for every stage of production.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 stagger-children">
                @forelse ($categories as $category)
                    <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 hover:border-brand-300 hover:shadow-brand-100/50">
                        {{-- Hover glow --}}
                        <div class="absolute inset-0 bg-gradient-to-br from-brand-50/0 to-brand-100/0 group-hover:from-brand-50/50 group-hover:to-brand-100/30 transition-all duration-500 rounded-2xl"></div>
                        <div class="relative">
                           @if($category->image)
    <div class="mb-5 overflow-hidden rounded-xl h-48 bg-gray-100">
        <img
            src="{{ asset('storage/' . $category->image) }}"
            alt="{{ $category->name }}"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
        >
    </div>
@else
    <div class="w-14 h-14 bg-brand-50 rounded-xl flex items-center justify-center mb-5">
        <svg class="w-7 h-7 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
    </div>
@endif
                            <h3 class="text-lg font-bold text-navy-900 mb-2 group-hover:text-brand-600 transition-colors">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">{{ Str::limit($category->description, 80) ?: 'View all products in this category' }}</p>
                            <div class="mt-4 flex items-center text-brand-500 text-sm font-semibold opacity-0 group-hover:opacity-100 translate-x-0 group-hover:translate-x-1 transition-all duration-300">
                                View Products
                                <svg class="ml-1.5 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        <p class="font-medium">Categories coming soon</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         FEATURED PRODUCTS — Auto-Sliding Carousel
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="section-padding">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-12 reveal">
                <div>
                    <span class="section-subtitle">Featured</span>
                    <h2 class="section-title mt-3">Our Products</h2>
                </div>
                <a href="{{ route('products.index') }}" class="mt-4 sm:mt-0 inline-flex items-center text-brand-500 font-semibold hover:text-brand-600 group transition-colors">
                    View All
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            {{-- Carousel Container --}}
            <div class="relative">
                {{-- Navigation Arrows --}}
                <button onclick="scrollCarousel(-1)" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 w-11 h-11 bg-white rounded-full shadow-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:text-brand-500 hover:border-brand-300 hover:shadow-xl transition-all duration-300 hidden sm:flex">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button onclick="scrollCarousel(1)" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 w-11 h-11 bg-white rounded-full shadow-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:text-brand-500 hover:border-brand-300 hover:shadow-xl transition-all duration-300 hidden sm:flex">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                {{-- Scrollable Track --}}
                <div id="productCarousel" class="flex gap-6 overflow-x-auto scroll-smooth pb-4 snap-x snap-mandatory scrollbar-hide" style="scrollbar-width:none;-ms-overflow-style:none;">
                    @forelse ($featuredProducts as $product)
                        <div class="snap-start shrink-0 w-[280px] sm:w-[320px] lg:w-[350px]">
                            <a href="{{ route('products.show', $product->slug) }}" class="group block bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 hover:border-brand-200">
                                <div class="aspect-[4/3] bg-gray-50 overflow-hidden relative">
                                    @if ($product->image)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" loading="lazy">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-50 to-gray-50">
                                            <svg class="w-20 h-20 text-brand-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                    @endif
                                    {{-- Price badge --}}
                                    @if ($product->mrp)
                                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm text-brand-600 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                                            ₹{{ number_format($product->mrp, 0) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="p-5">
                                    @if ($product->category)
                                        <span class="inline-block text-[10px] font-bold text-brand-600 bg-brand-50 px-2.5 py-1 rounded-full uppercase tracking-wider mb-2">{{ $product->category->name }}</span>
                                    @endif
                                    <h3 class="text-base font-bold text-navy-900 group-hover:text-brand-600 transition-colors line-clamp-1">{{ $product->name }}</h3>
                                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $product->short_description ?? Str::limit($product->description, 80) }}</p>
                                    <div class="mt-4 flex items-center justify-between">
                                        <span class="text-sm font-semibold text-brand-500 group-hover:text-brand-600 transition-colors">View Details</span>
                                        <svg class="w-4 h-4 text-brand-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16 w-full">
                            <p class="text-gray-500 font-medium">Featured products coming soon!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         WHY CHOOSE VETFASS
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="section-padding bg-gradient-to-br from-navy-900 via-navy-800 to-brand-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <div class="absolute top-10 left-10 w-64 h-64 bg-brand-400 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-10 right-10 w-48 h-48 bg-brand-300 rounded-full blur-[80px]"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 reveal">
                <h2 class="text-3xl lg:text-4xl font-bold">Why Poultry Farmers Choose VETFASS</h2>
                <p class="text-gray-400 mt-3 text-lg">Trusted partner for poultry health and productivity</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8 stagger-children">
                @foreach ([
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Scientifically Formulated', 'desc' => 'Every product is developed through rigorous research and backed by veterinary science for proven results.'],
                    ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Fast-Acting Results', 'desc' => 'Our feed supplements deliver visible improvements in bird health, weight gain, and egg production within weeks.'],
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Expert Support', 'desc' => 'Our team of poultry health experts provides personalized guidance and ongoing support to every client.'],
                ] as $feature)
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 hover:border-white/20 transition-all duration-500 group">
                        <div class="w-12 h-12 bg-brand-500/20 rounded-xl flex items-center justify-center mb-5 group-hover:bg-brand-500/30 group-hover:scale-110 transition-all duration-500">
                            <svg class="w-6 h-6 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $feature['icon'] }}"/></svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-sm text-gray-400 leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         CONTACT CTA
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="section-padding">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-brand-500 to-brand-600 rounded-3xl p-8 lg:p-16 text-center text-white relative overflow-hidden reveal-scale">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/3"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/3"></div>
                <div class="relative">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-4">Ready to Boost Your Poultry Farm?</h2>
                    <p class="text-brand-100 text-lg mb-8 max-w-2xl mx-auto">Connect with our team to learn how VETFASS products can improve your flock's health and productivity.</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('contact.index') }}" class="inline-flex items-center px-8 py-3.5 bg-white text-brand-600 font-semibold rounded-xl hover:bg-brand-50 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98]">
                            Get In Touch
                        </a>
                        <a href="https://wa.me/3136246265" target="_blank" class="inline-flex items-center px-8 py-3.5 bg-green-500 text-white font-semibold rounded-xl hover:bg-green-600 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98]">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            WhatsApp Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         HERO SLIDER + CAROUSEL JAVASCRIPT
    ═══════════════════════════════════════════════════════════════ --}}
    @push('scripts')
    <script>
        // Hero auto-sliding images
        (function() {
            const slides = document.querySelectorAll('.hero-slide');
            if (slides.length <= 1) return;
            let current = 0;
            setInterval(() => {
                slides[current].classList.remove('opacity-100');
                slides[current].classList.add('opacity-0');
                current = (current + 1) % slides.length;
                slides[current].classList.remove('opacity-0');
                slides[current].classList.add('opacity-100');
            }, 4000);
        })();

        // Product carousel scroll
        function scrollCarousel(direction) {
            const el = document.getElementById('productCarousel');
            const scrollAmount = 370;
            el.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
        }

        // Auto-scroll carousel every 5 seconds
        (function() {
            const el = document.getElementById('productCarousel');
            if (!el) return;
            let dir = 1;
            setInterval(() => {
                if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 10) dir = -1;
                if (el.scrollLeft <= 0) dir = 1;
                el.scrollBy({ left: dir * 370, behavior: 'smooth' });
            }, 5000);
        })();
    </script>
    @endpush

</x-layouts.website>