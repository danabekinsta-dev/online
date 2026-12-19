
<!DOCTYPE HTML>
<html>
	<head>
	<title>Shopping Cart — Footwear</title>
	@include('home.css')
	</head>
	<body>

	<div class="colorlib-loader"></div>

	<div id="page">
		@include('home.header')

        <section class="h-100 h-custom" style="background-color: #d2c9ff;">
            <div class="container py-5 h-100">
              <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12">
                  <div class="card card-registration card-registration-2" style="border-radius: 15px;">
                    <div class="card-body p-0">
                      <div class="row g-0">
                        <div class="col-lg-8">
                          <div class="p-5">
                              @php
                                  $i = 0;
                                  $total_price = 0;
                              @endphp
                             @if (Session::has('message'))

                             <div class="alert alert-success alert-dismissible">
                                 <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                 <strong>{{session()->get('message')}}</strong>
                             </div>
                             @endif
                            <hr class="my-4">
                            @foreach ($carts as $cart)

                            <div class="row mb-4 d-flex justify-content-between align-items-center">
                              <div class="col-md-2 col-lg-2 col-xl-2">
                                <img
                                  src="{{ asset($cart->img ? 'storage/product-img/'.$cart->img : 'home/images/item-1.jpg') }}"
                                  class="img-fluid rounded-3" alt="{{ $cart->product_name }}" loading="lazy" decoding="async">
                              </div>
                              <div class="col-md-3 col-lg-3 col-xl-3">
                                <h6 class="text-muted">{{$cart->product_name}}</h6>
                              </div>
                              <div class="col-md-3 col-lg-2 col-xl-2 offset-lg-1">
                                <h6 class="mb-0">$ {{$cart->total_price}}</h6>
                              </div>
                              <div class="col-md-1 col-lg-1 col-xl-1 text-end">
                                <form action="{{ route('deleteFromCart', $cart->id) }}" method="POST">
                                  @csrf
                                  <button type="submit" class="btn btn-link text-muted p-0" aria-label="Remove {{ $cart->product_name }} from cart"><i class="ion-ios-close" aria-hidden="true"></i></button>
                                </form>
                              </div>
                            </div>
                            <hr class="my-4">

                            @php
                                $i++;
                                $total_price = $total_price+$cart->total_price;
                            @endphp
                            @endforeach
                            @if ($i === 0)
                                <p class="text-muted">Your cart is empty.</p>
                            @endif
                            <div class="d-flex justify-content-between align-items-center mb-5">
                                <h1 class="fw-bold mb-0 text-black">In The Cart</h1>
                                @if ($i == 1)
                                <h6 class="mb-0 text-muted">{{$i}} Product</h6>

                                @else
                                <h6 class="mb-0 text-muted">{{$i}} Products</h6>
                                @endif
                              </div>


                            <hr class="my-4">

                            <div class="pt-5">
                              <h6 class="mb-0"><a href="/" class="text-body"><i
                                    class="icon-arrow-left mr-2" aria-hidden="true"></i>Back to shop</a></h6>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-4 bg-grey">
                          <div class="p-5">
                            <h3 class="fw-bold mb-5 mt-2 pt-1">Summary</h3>
                            {{-- <hr class="my-4"> --}}

                            {{-- <div class="d-flex justify-content-between mb-4">
                              <h5 class="text-uppercase">items 3</h5>
                              <h5>в‚¬ 132.00</h5>
                            </div>

                            <h5 class="text-uppercase mb-3">Shipping</h5>

                            <div class="mb-4 pb-2">
                              <select class="select">
                                <option value="1">Standard-Delivery- в‚¬5.00</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                                <option value="4">Four</option>
                              </select>
                            </div>

                            <h5 class="text-uppercase mb-3">Give code</h5>

                            <div class="mb-5">
                              <div class="form-outline">
                                <input type="text" id="form3Examplea2" class="form-control form-control-lg" />
                                <label class="form-label" for="form3Examplea2">Enter your code</label>
                              </div>
                            </div> --}}

                            <hr class="my-4">
                            <form action="{{route('addToOrder')}}" method="post">
                                @csrf
                            <div class="d-flex justify-content-between mb-5">
                              <h5 class="text-uppercase">Total price</h5>
                              <h5>$ {{ number_format($total_price, 2) }}</h5>
                            </div>

                            <button type="submit" style="color: white" class="btn bg-dark btn-block btn-lg" @disabled($i === 0)>Order</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>



	</div>

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="ion-ios-arrow-up"></i></a>
	</div>

	<!-- jQuery -->
	@include('home.js')

	</body>
</html>
