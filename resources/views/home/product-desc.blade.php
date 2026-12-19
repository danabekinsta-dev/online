<!DOCTYPE HTML>
<html>
	<head>
        <title>{{ $product->name }} — Footwear</title>
	      @include('home.css')

 <style>
  .icon-hover:hover {
  border-color: #3b71ca !important;
  background-color: white !important;
  color: #3b71ca !important;
}

.icon-hover:hover i {
  color: #3b71ca !important;
}
 </style>
	</head>
	<body>

	<div class="colorlib-loader"></div>

	<div id="page">
			@include('home.header')

        @if ($errors->any())
            <div class="container"><div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div></div>
        @endif

        @if (session('message'))
            <div class="alert alert-info alert-dismissible" role="alert">
                <span>{{ session('message') }}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
            </div>
        @endif


                      <!-- content -->
                      <section class="py-5">
                        <div class="container">
                          <div class="row gx-5">
                            <aside class="col-lg-4">
                              <div class="border rounded-4 mb-3 d-flex justify-content-center">
                                <img
                                  style="max-width: 100%; max-height: 100vh; margin: auto;"
                                  class="rounded-4 fit"
                                  src="{{ asset($product->img ? 'storage/product-img/'.$product->img : 'home/images/item-1.jpg') }}"
                                  alt="{{ $product->name }}"
                                  loading="eager"
                                  fetchpriority="high"
                                  decoding="async"
                                >
                              </div>
                            </aside>
                            <main class="col-lg-6">
                              <div class="ps-lg-3">
                                <h4 class="title text-dark">
                                 {{$product->name}}
                                </h4>


                                <div class="mb-3">
                                  @if($product->discount_price == NULL)
                                  <span class="h5">{{$product->price}}</span>
                                  @else
                                  <span class="h5">{{$product->discount_price}}</span>
                                  @endif
                                  <span class="text-muted">/per box</span>
                                </div>

                                <p>
                                 {{$product->desc}}
                                </p>

                                <div class="row">
                                  <dt class="col-3">Count:</dt>
                                  <dd class="col-9">{{$product->quantity}}</dd>


                                </div>

                                <hr />

                                <div class="row mb-4">

                                  <!-- col.// -->
                                  <div class="col-md-4 col-6 mb-3">
                                    <label class="mb-2 d-block">Quantity</label>
                                    <form action="{{ route('addToCart',$product->id) }}" method="post">
                                      @csrf
                                         @php($inStock = (int) $product->quantity > 0)
                                         <div class="input-group">
                                             <button type="button" class="quantity-left-minus btn bg-primary btn-number" aria-label="Decrease quantity" @disabled(!$inStock)>−</button>
                                             <input type="number" id="quantity" name="quantity" class="form-control input-number" value="{{ $inStock ? 1 : 0 }}" min="1" max="{{ $product->quantity }}" required @disabled(!$inStock)>
                                             <button type="button" class="quantity-right-plus btn bg-success btn-number" aria-label="Increase quantity" @disabled(!$inStock)>+</button>
                                         </div>
                                         <button type="submit" class="mt-5 btn bg-primary" @disabled(!$inStock)><i class="ion-ios-basket mr-1" aria-hidden="true"></i>Add To Cart</button>
                                         @unless($inStock)<small class="d-block mt-2 text-danger">Out of stock</small>@endunless
                                 </form>
                                  </div>
                                </div>
                                <a href="{{ route('cartViewProduct') }}" class="btn btn-warning shadow-0">View cart</a>
                                <form action="{{ route('addToSave', $product->id) }}" method="POST" class="d-inline">
                                  @csrf
                                  <button type="submit" class="btn btn-light border border-secondary py-2 icon-hover px-3"><i class="ion-ios-heart mr-1" aria-hidden="true"></i> Save</button>
                                </form>
                              </div>
                            </main>
                          </div>
                        </div>
                      </section>
	</div>

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="ion-ios-arrow-up"></i></a>
	</div>

	<!-- jQuery -->
	@include('home.js')
    <script src="{{ asset('home/js/quantity.js') }}" defer></script>

	</body>
</html>
