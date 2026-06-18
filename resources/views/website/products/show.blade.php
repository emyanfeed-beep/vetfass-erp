<x-layouts.website :pageTitle="$product->name . ' — VETFASS'">

    {{-- Breadcrumb --}}
    <div class="bg-gray-50 border-b border-gray-100 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-brand-500 transition-colors">Home</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('products.index') }}" class="hover:text-brand-500 transition-colors">Products</a>
                @if ($product->category)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <a href="{{ route('products.index', ['category_id' => $product->category_id]) }}" class="hover:text-brand-500 transition-colors">{{ $product->category->name }}</a>
                @endif
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-navy-900 font-medium">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    {{-- Product Main Section --}}
    <section class="py-10 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16">

                {{-- Product Image --}}
                <div class="animate-fade-in">
                    <div class="bg-gray-50 rounded-3xl overflow-hidden border border-gray-100 aspect-square flex items-center justify-center">
                        @if ($product->image)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="text-center p-8">
                                <svg class="w-32 h-32 text-brand-200 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                <p class="text-gray-400 mt-4 text-sm">Product image coming soon</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Product Info --}}
                <div class="animate-slide-up">
                    @if ($product->category)
                        <a href="{{ route('products.index', ['category_id' => $product->category_id]) }}" class="inline-flex items-center text-xs font-semibold text-brand-600 bg-brand-50 px-3 py-1.5 rounded-full hover:bg-brand-100 transition-colors mb-4">
                            {{ $product->category->name }}
                        </a>
                    @endif

                    <h1 class="text-3xl lg:text-4xl font-extrabold text-navy-900 mb-4">{{ $product->name }}</h1>

                    @if ($product->mrp)
                        <p class="text-3xl font-extrabold text-brand-500 mb-6">₹{{ number_format($product->mrp, 2) }}</p>
                    @endif

                    @if ($product->short_description)
                        <p class="text-gray-600 text-lg leading-relaxed mb-8">{{ $product->short_description }}</p>
                    @endif

                    {{-- Quick Info --}}
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        @if ($product->packing)
                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Packing</p>
                                <p class="text-sm font-semibold text-navy-900">{{ $product->packing }}</p>
                            </div>
                        @endif
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Status</p>
                            <span class="inline-flex items-center text-xs font-semibold text-green-700 bg-green-100 px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span>
                                Available
                            </span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-wrap gap-4">
                        <a href="https://wa.me/3136246265?text=Hello%20VETFASS%2C%20I%20am%20interested%20in%20{{ urlencode($product->name) }}.%20Please%20share%20details."
                           target="_blank"
                           class="btn-brand flex-1 sm:flex-none">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Inquire via WhatsApp
                        </a>
                        <a href="{{ route('contact.index') }}" class="btn-brand-outline flex-1 sm:flex-none">
                            Request Quote
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Product Details Tabs --}}
    @if ($product->description || $product->composition || $product->benefits || $product->dosage)
    <section class="py-10 lg:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8">

                {{-- Description --}}
                @if ($product->description)
                    <div class="lg:col-span-3 bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-navy-900 mb-4 flex items-center">
                            <span class="w-1 h-6 bg-brand-500 rounded-full mr-3"></span>
                            Description
                        </h2>
                        <div class="text-gray-600 leading-relaxed prose prose-sm max-w-none">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>
                @endif

                {{-- Composition --}}
                @if ($product->composition)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover">
                        <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-navy-900 mb-3">Composition</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{!! nl2br(e($product->composition)) !!}</p>
                    </div>
                @endif

                {{-- Benefits --}}
                @if ($product->benefits)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover">
                        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-navy-900 mb-3">Benefits</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{!! nl2br(e($product->benefits)) !!}</p>
                    </div>
                @endif

                {{-- Dosage --}}
                @if ($product->dosage)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover">
                        <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-navy-900 mb-3">Dosage</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{!! nl2br(e($product->dosage)) !!}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- Related Products --}}
    @if ($relatedProducts->count())
    <section class="section-padding">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <span class="section-subtitle">Related</span>
                    <h2 class="section-title mt-2">Similar Products</h2>
                </div>
                <a href="{{ route('products.index', ['category_id' => $product->category_id]) }}" class="text-brand-500 font-semibold text-sm hover:text-brand-600 inline-flex items-center group">
                    View All
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($relatedProducts as $related)
                    <a href="{{ route('products.show', $related->slug) }}" class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                        <div class="img-zoom aspect-[4/3] bg-gray-50">
                            @if ($related->image)
                                <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-50 to-gray-50">
                                    <svg class="w-12 h-12 text-brand-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-navy-900 group-hover:text-brand-500 transition-colors line-clamp-2">{{ $related->name }}</h3>
                            @if ($related->mrp)
                                <p class="text-brand-500 font-bold mt-2">₹{{ number_format($related->mrp, 2) }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

</x-layouts.website>