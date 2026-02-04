<x-layouts::app :title="__('Edit Store')">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <h4 class="mb-0">{{ __('Edit Store') }}</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('stores.update', $store) }}">
                            @csrf
                            @method('PUT')

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $store->name) }}" class="form-control" required>
                            </div>

                            <!-- Slug -->
                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug (URL)</label>
                                <input type="text" name="slug" id="slug" value="{{ old('slug', $store->slug) }}" class="form-control" required>
                            </div>

                            <!-- WhatsApp -->
                            <div class="mb-3">
                                <label for="whatsapp_number" class="form-label">WhatsApp Number</label>
                                <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', $store->whatsapp_number) }}" class="form-control" required>
                            </div>

                            <!-- Logo URL -->
                            <div class="mb-3">
                                <label for="logo_url" class="form-label">Logo URL</label>
                                <input type="url" name="logo_url" id="logo_url" value="{{ old('logo_url', $store->logo_url) }}" class="form-control">
                            </div>

                            <!-- Currency -->
                            <div class="mb-3">
                                <label for="currency" class="form-label">Currency</label>
                                <select name="currency" id="currency" class="form-select">
                                    <option value="USD" {{ old('currency', $store->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="EUR" {{ old('currency', $store->currency) == 'EUR' ? 'selected' : '' }}>EUR</option>
                                    <option value="VES" {{ old('currency', $store->currency) == 'VES' ? 'selected' : '' }}>VES</option>
                                </select>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $store->description) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('stores.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    Update Store
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
