@if ($products->isEmpty())
    <div class="text-muted px-3 py-2">No results found.</div>
@else
    @foreach($products as $product)
        <div class="search-item product-card" data-id="{{ $product->id }}" style="cursor: pointer;">
            <div class="d-flex align-items-center gap-3 px-2 text-decoration-none text-dark">
                <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}" width="60" height="60" class="rounded object-fit-cover" style="flex-shrink: 0;">
                <div class="flex-grow-1">
                    <div class="fw-medium">{{ \Illuminate\Support\Str::limit($product->name, 50) }}</div>
                </div>
            </div>
        </div>
    @endforeach
@endif
