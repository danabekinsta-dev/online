<div class="colorlib-product" id="products">
    <div class="container">
        <div class="row">
            <div class="col-sm-8 offset-sm-2 text-center colorlib-heading">
                @if (request()->filled('q'))
                    <h2>Search results</h2>
                    <p>Matches for “{{ request('q') }}”</p>
                @else
                    <h2>Best Sellers</h2>
                @endif
            </div>
        </div>
        <div class="row row-pb-md">
            @forelse ($products as $product)
                <div class="col-lg-3 mb-4 text-center">
                    <div class="product-entry border">
                        <a href="{{ route('descProduct', $product->id) }}" class="prod-img">
                            <img
                                src="{{ asset($product->img ? 'storage/product-img/'.$product->img : 'home/images/item-1.jpg') }}"
                                class="img-fluid"
                                alt="{{ $product->name }}"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                decoding="async"
                            >
                        </a>

                        <div class="desc">
                            <h2><a href="{{ route('descProduct', $product->id) }}">{{ $product->name }}</a></h2>
                            @if ($product->discount_price === null)
                                <span class="price">${{ $product->price }}</span>
                            @else
                                <del><span class="price">${{ $product->price }}</span></del>
                                <span class="price">${{ $product->discount_price }}</span>
                            @endif
                        </div>

                        <form action="{{ route('addToSave', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light border border-secondary py-2 icon-hover px-3">
                                <i class="ion-ios-heart mr-1" aria-hidden="true"></i> Save
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p>{{ request()->filled('q') ? 'No products match your search.' : 'No products are available yet.' }}</p>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="row justify-content-center">
                <div class="col-auto">{{ $products->links() }}</div>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12 text-center">
                <p><a href="{{ route('home') }}" class="btn btn-primary btn-lg">Shop All Products</a></p>
            </div>
        </div>
    </div>
</div>
