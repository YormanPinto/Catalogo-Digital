<x-layouts::app :title="__('Edit Product')">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <h4 class="mb-0">{{ __('Edit Product') }}</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Store Selection -->
                            <div class="mb-3">
                                <label for="store_id" class="form-label">Store</label>
                                <select name="store_id" id="store_id" class="form-select" required>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}" {{ $product->store_id == $store->id ? 'selected' : '' }}>{{ $store->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Category Selection -->
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select name="category_id" id="category_id" class="form-select">
                                    <option value="">-- None --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }} ({{ $category->store->name }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" class="form-control" required>
                            </div>

                            <!-- Images -->
                            <div class="mb-3">
                                <label class="form-label">Current Images</label>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @if($product->image_url)
                                         <!-- Main Legacy Image -->
                                        <div class="position-relative">
                                            <img src="{{ $product->image_url }}" alt="Main Image" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                    @endif
                                    @foreach($product->images as $image)
                                        <div class="position-relative">
                                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Product Image" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                            {{-- Delete button could go here --}}
                                        </div>
                                    @endforeach
                                </div>
                                
                                <label for="images" class="form-label">Add More Images</label>
                                <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*">
                                <div class="form-text">Supported formats: jpeg, png, jpg, gif, webp.</div>
                            </div>
                            
                            <!-- Legacy Image URL (Hidden or Readonly if needed, primarily for compatibility) -->
                            {{-- <input type="hidden" name="image_url" value="{{ $product->image_url }}"> --}}

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
                            </div>

                            <!-- Is Active -->
                            <div class="mb-3 form-check">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="form-check-input">
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    Update Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
