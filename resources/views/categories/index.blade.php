<x-layouts::app :title="__('Categories')">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0 text-gray-800 dark:text-gray-200">
                {{ __('My Categories') }}
            </h2>
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                {{ __('Create Category') }}
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                @if($categories->isEmpty())
                    <div class="p-4 text-center text-muted">
                        {{ __('You have no categories yet.') }}
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Store</th>
                                    <th scope="col" class="px-4 py-3">Name</th>
                                    <th scope="col" class="px-4 py-3 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                    <tr>
                                        <td class="px-4 py-3 text-muted">{{ $category->store->name }}</td>
                                        <td class="px-4 py-3 fw-medium">{{ $category->name }}</td>
                                        <td class="px-4 py-3 text-end">
                                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-primary btn-sm me-2">Edit</a>
                                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?');">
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
