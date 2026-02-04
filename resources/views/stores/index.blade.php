<x-layouts::app :title="__('Stores')">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0 text-gray-800 dark:text-gray-200">
                {{ __('My Stores') }}
            </h2>
            <a href="{{ route('stores.create') }}" class="btn btn-primary btn-sm">
                {{ __('Create Store') }}
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                @if($stores->isEmpty())
                    <div class="p-4 text-center text-muted">
                        {{ __('You have no stores yet.') }}
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Tienda</th>
                                    <th scope="col" class="px-4 py-3">WhatsApp</th>
                                    <th scope="col" class="px-4 py-3">Enlace</th>
                                    <th scope="col" class="px-4 py-3 text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stores as $store)
                                    <tr>
                                        <td class="px-4 py-3 fw-medium">{{ $store->name }}</td>
                                        <td class="px-4 py-3 text-muted">{{ $store->whatsapp_number }}</td>
                                        <td class="px-4 py-3 text-muted">
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ url($store->slug) }}" target="_blank" class="text-decoration-none text-truncate" title="{{ url($store->slug) }}">
                                                    {{ url($store->slug) }}
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ url($store->slug) }}').then(() => alert('Enlace copiado!'))" title="Copiar enlace">
                                                    <i class="bi bi-clipboard"></i> Copiar
                                                </button>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-end">
                                            <a href="{{ route('stores.edit', $store) }}" class="btn btn-outline-primary btn-sm me-2">Edit</a>
                                            <form action="{{ route('stores.destroy', $store) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?');">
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
