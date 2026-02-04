<x-layouts::app :title="__('Create Category')">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <h4 class="mb-0">{{ __('Create New Category') }}</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('categories.store') }}">
                            @csrf

                            <!-- Store Selection -->
                            <div class="mb-3">
                                <label for="store_id" class="form-label">Store</label>
                                <select name="store_id" id="store_id" class="form-select" required>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter category name" required>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('categories.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    Create Category
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
