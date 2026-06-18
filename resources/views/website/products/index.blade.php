<x-layouts.website :pageTitle="'Products — VETFASS Poultry Healthcare'">

    {{-- Hero --}}
    <section class="bg-gradient-to-r from-navy-900 to-brand-800 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl lg:text-5xl font-extrabold mb-4">Our Products</h1>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                @if ($selectedCategory)
                    Browsing: <span class="font-semibold text-brand-400">{{ $selectedCategory->name }}</span>
                @else
                    Science-backed poultry healthcare products for every stage of production.
                @endif
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Filters --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 lg:p-6 mb-8">
                <form method="GET" action="{{ route('products.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search products..."
                                   class="input-field pl-11">
                        </div>
                    </div>
                    <div class="sm:w-56">
                        <select name="category_id" class="input-field">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-brand px-8">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Search
                    </button>
                    @if ($search || $categoryId)
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            {{-- Products Grid --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8">
                @forelse ($products as $product)
                    <a href="{{ route('products.show', $product->slug) }}" class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                        <div class="img-zoom aspect-[4/3] bg-gray-50">
                            @if ($product->image)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-50 to-gray-50">
                                    <svg class="w-16 h-16 text-brand-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            @if ($product->category)
                                <span class="inline-block text-xs font-semibold text-brand-600 bg-brand-50 px-3 py-1 rounded-full mb-2">{{ $product->category->name }}</span>
                            @endif
                            <h3 class="text-base font-bold text-navy-900 group-hover:text-brand-500 transition-colors line-clamp-2">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1.5 line-clamp-2">{{ $product->short_description ?? Str::limit($product->description, 80) }}</p>
                            @if ($product->mrp)
                                <p class="text-lg font-bold text-brand-500 mt-3">₹{{ number_format($product->mrp, 2) }}</p>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-20">
                        <div class="w-20 h-20 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">No products found</h3>
                        <p class="text-gray-500">@if ($search || $categoryId) Try different search or filter. @else Products coming soon! @endif</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
                <div class="mt-12">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </section>

</x-layouts.website>