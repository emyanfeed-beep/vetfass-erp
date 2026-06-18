<x-layouts.admin :pageTitle="'Edit Product'">

    <div class="mb-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-gray-600">Dashboard</a></li>
                <li><span class="text-gray-300">/</span></li>
                <li><a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-gray-600">Products</a></li>
                <li><span class="text-gray-300">/</span></li>
                <li><span class="text-gray-700 font-medium">Edit</span></li>
            </ol>
        </nav>
    </div>

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Edit Product</h2>
        <p class="mt-1 text-sm text-gray-600">Update: <span class="font-medium text-gray-900">{{ $product->name }}</span></p>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ═══ Main Content ═══ --}}
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Basic Information</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Product Name <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                                   class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('name') border-red-500 @enderror">
                            @error('name') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1.5">Short Description</label>
                            <textarea id="short_description" name="short_description" rows="2"
                                      class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('short_description') border-red-500 @enderror">{{ old('short_description', $product->short_description) }}</textarea>
                            @error('short_description') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Full Description</label>
                            <textarea id="description" name="description" rows="5"
                                      class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
                            @error('description') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Product Details</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="composition" class="block text-sm font-medium text-gray-700 mb-1.5">Composition</label>
                            <textarea id="composition" name="composition" rows="3"
                                      class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('composition') border-red-500 @enderror">{{ old('composition', $product->composition) }}</textarea>
                            @error('composition') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="benefits" class="block text-sm font-medium text-gray-700 mb-1.5">Benefits</label>
                            <textarea id="benefits" name="benefits" rows="3"
                                      class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('benefits') border-red-500 @enderror">{{ old('benefits', $product->benefits) }}</textarea>
                            @error('benefits') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="dosage" class="block text-sm font-medium text-gray-700 mb-1.5">Dosage</label>
                            <textarea id="dosage" name="dosage" rows="3"
                                      class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('dosage') border-red-500 @enderror">{{ old('dosage', $product->dosage) }}</textarea>
                            @error('dosage') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="packing" class="block text-sm font-medium text-gray-700 mb-1.5">Packing</label>
                                <input type="text" id="packing" name="packing" value="{{ old('packing', $product->packing) }}"
                                       class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('packing') border-red-500 @enderror">
                                @error('packing') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="mrp" class="block text-sm font-medium text-gray-700 mb-1.5">MRP (₹)</label>
                                <input type="number" id="mrp" name="mrp" value="{{ old('mrp', $product->mrp) }}" step="0.01" min="0"
                                       class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('mrp') border-red-500 @enderror">
                                @error('mrp') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">SEO Information</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1.5">Meta Title</label>
                            <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}"
                                   class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('meta_title') border-red-500 @enderror">
                            @error('meta_title') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1.5">Meta Description</label>
                            <textarea id="meta_description" name="meta_description" rows="2"
                                      class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('meta_description') border-red-500 @enderror">{{ old('meta_description', $product->meta_description) }}</textarea>
                            @error('meta_description') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ Sidebar ═══ --}}
            <div class="space-y-6">

                <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Publishing</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1.5">Category <span class="text-red-500">*</span></label>
                            <select id="category_id" name="category_id" required class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('category_id') border-red-500 @enderror">
                                <option value="">Select Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="flex items-center cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 text-gray-900 border-gray-300 rounded focus:ring-gray-900">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </label>
                        </div>
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $product->sort_order) }}" min="0"
                                   class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 @error('sort_order') border-red-500 @enderror">
                            @error('sort_order') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Product Image</h3>
                    <div>
                        <div id="imagePreview" class="{{ $product->image ? '' : 'hidden' }} mb-4">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-40 object-cover rounded-lg border border-gray-200">
                        </div>
                        <div id="imageUpload" class="flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-gray-400 transition-colors">
                            <div class="text-center">
                                <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <div class="mt-2">
                                    <label for="image" class="cursor-pointer">
                                        <span class="text-sm font-medium text-gray-900 hover:text-gray-700">Change image</span>
                                        <input type="file" id="image" name="image" accept="image/jpg,image/jpeg,image/png,image/webp" class="sr-only" onchange="previewImage(this)">
                                    </label>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">JPG, PNG, WebP up to 2MB</p>
                            </div>
                        </div>
                        @error('image') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        @if ($product->image)
                            <p class="mt-2 text-xs text-gray-500">Current: {{ basename($product->image) }}</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                    <div class="space-y-3">
                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Update Product
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const upload = document.getElementById('imageUpload');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.querySelector('img').src = e.target.result;
                    preview.classList.remove('hidden');
                    upload.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</x-layouts.admin>