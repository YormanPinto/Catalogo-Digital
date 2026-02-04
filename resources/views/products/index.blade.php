<x-layouts::app :title="__('Products')">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0 text-gray-800 dark:text-gray-200">
                {{ __('My Products') }}
            </h2>
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                {{ __('Create Product') }}
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                @if($products->isEmpty())
                    <div class="p-4 text-center text-muted">
                        {{ __('You have no products yet.') }}
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Store</th>
                                    <th scope="col" class="px-4 py-3">Category</th>
                                    <th scope="col" class="px-4 py-3">Name</th>
                                    <th scope="col" class="px-4 py-3">Price</th>
                                    <th scope="col" class="px-4 py-3">Status</th>
                                    <th scope="col" class="px-4 py-3 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                    <tr>
                                        <td class="px-4 py-3 text-muted">{{ $product->store->name }}</td>
                                        <td class="px-4 py-3 text-muted">{{ $product->category->name ?? '-' }}</td>
                                        <td class="px-4 py-3 fw-medium">{{ $product->name }}</td>
                                        <td class="px-4 py-3">{{ $product->price }}</td>
                                        <td class="px-4 py-3">
                                            @if($product->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-end">
                                            <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary btn-sm me-2">Edit</a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts::app>
