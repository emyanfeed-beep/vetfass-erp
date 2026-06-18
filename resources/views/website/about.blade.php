<x-layouts.website :pageTitle="'About Us — VETFASS Poultry Healthcare'">

    {{-- Hero --}}
    <section class="bg-gradient-to-r from-navy-900 to-brand-800 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl lg:text-5xl font-extrabold mb-4">About VETFASS</h1>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto">Pioneering poultry healthcare with science, quality, and dedication.</p>
        </div>
    </section>

    {{-- Our Story --}}
    <section class="section-padding">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div>
                    <span class="section-subtitle">Our Story</span>
                    <h2 class="section-title mt-3 mb-6">Dedicated to Poultry Health Excellence</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        VETFASS was founded with a mission to provide poultry farmers with world-class healthcare products that improve bird health, boost productivity, and increase farm profitability. Over the years, we have grown into a trusted name in the poultry healthcare industry.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Our state-of-the-art manufacturing facility adheres to WHO-GMP standards, ensuring every feed supplement, health product, and veterinary solution meets the highest quality benchmarks.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        With a global distribution network and a commitment to continuous research and development, VETFASS is dedicated to advancing poultry healthcare across the world.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-brand-50 to-brand-100/50 rounded-3xl p-8 lg:p-12">
                    <div class="space-y-5">
                        @foreach ([
                            ['title' => 'WHO-GMP Certified', 'desc' => 'Manufacturing meets international quality standards.'],
                            ['title' => 'In-House R&D', 'desc' => 'Dedicated research team developing innovative poultry formulations.'],
                            ['title' => 'Global Distribution', 'desc' => 'Trusted by poultry farms in countries worldwide.'],
                            ['title' => 'Expert Team', 'desc' => 'Veterinarians and nutritionists backing every product.'],
                        ] as $item)
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-brand-500 rounded-lg flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-navy-900">{{ $item['title'] }}</h4>
                                    <p class="text-sm text-gray-600">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission & Vision --}}
    <section class="section-padding bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white p-8 lg:p-10 rounded-2xl shadow-sm border border-gray-100 card-hover">
                    <div class="w-14 h-14 bg-brand-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-navy-900 mb-4">Our Mission</h3>
                    <p class="text-gray-600 leading-relaxed">To deliver innovative, high-quality, and scientifically-formulated poultry healthcare products that improve bird health, boost productivity, and support the livelihoods of poultry farmers globally.</p>
                </div>
                <div class="bg-white p-8 lg:p-10 rounded-2xl shadow-sm border border-gray-100 card-hover">
                    <div class="w-14 h-14 bg-brand-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-navy-900 mb-4">Our Vision</h3>
                    <p class="text-gray-600 leading-relaxed">To be the world's most trusted poultry healthcare brand, recognized for scientific innovation, product quality, and unwavering commitment to farmer success and animal welfare.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Core Values --}}
    <section class="section-padding">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="section-subtitle">What Drives Us</span>
                <h2 class="section-title mt-3">Our Core Values</h2>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Quality', 'desc' => 'Uncompromising standards in every product we manufacture.'],
                    ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Innovation', 'desc' => 'Continuous R&D for cutting-edge poultry formulations.'],
                    ['icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'title' => 'Integrity', 'desc' => 'Transparent, honest dealings with every partner.'],
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Partnership', 'desc' => 'Building lasting relationships with poultry farmers.'],
                ] as $value)
                    <div class="text-center p-6 bg-white rounded-2xl border border-gray-100 shadow-sm card-hover">
                        <div class="w-16 h-16 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
                            <svg class="w-8 h-8 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $value['icon'] }}"/></svg>
                        </div>
                        <h4 class="font-bold text-navy-900 mb-1">{{ $value['title'] }}</h4>
                        <p class="text-sm text-gray-600">{{ $value['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-brand-500 to-brand-600 rounded-3xl p-8 lg:p-14 text-center text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/3"></div>
                <div class="relative">
                    <h2 class="text-3xl font-bold mb-4">Partner With VETFASS</h2>
                    <p class="text-brand-100 text-lg mb-8 max-w-xl mx-auto">Join our growing network of poultry farmers and distributors worldwide.</p>
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center px-8 py-3.5 bg-white text-brand-600 font-semibold rounded-lg hover:bg-brand-50 transition-colors shadow-lg">
                        Get In Touch
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-layouts.website>