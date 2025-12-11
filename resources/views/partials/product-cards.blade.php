@foreach($products as $product)
    <div class="col-sm-6 col-md-4 col-lg-4 mb-4 wow fadeInUp">
        <a href="{{ route('products.details', $product->slug) }}" class="text-decoration-none text-dark" style="display: block; height: 100%;">
            <div class="card gradient-overlay  shadow-sm d-flex flex-column hover-lift">
                <div class="flash-overlay"></div>
                {{-- @php
                    $firstImage = null;
                    if (!empty($product->images) && is_array($product->images)) {
                        foreach ($product->images as $img) {
                            $firstImage = $img['upload'] ?? $img['url'] ?? null;
                            if ($firstImage) break;
                        }
                    }
                    $imageSrc = $firstImage
                        ? (Str::startsWith($firstImage, 'http') ? $firstImage : asset('storage/' . ltrim($firstImage, '/')))
                        : asset('images/t_and_a.png');
                @endphp --}}

                <div class="position-relative">
                    @if (!empty($product->image_url))                     
                        <img src="{{ asset('storage/'. $product->image_url) }}" class="card-img-top product-img img-fluid " alt="{{ $product->name }}">
                    {{-- @else
                        <img src="{{ $imageSrc }}" class="card-img-top product-img img-fluid " alt="{{ $product->name }}"> --}}
                    @endif
                    <div class="product-overlay-text position-absolute p-2">
                        <h6 class="mb-1">{{Str::limit($product->name, 30, '..') }}</h6>
                        {{-- <div class="d-flex flex-column align-items-start gap-1">
                            <span class="text-black">Dual Sim Capability</span>
                            <span class="text-black">Support 4G LTE</span>
                        </div> --}}
                    </div>
                </div>
            </div>
        </a>
    </div>
@endforeach
