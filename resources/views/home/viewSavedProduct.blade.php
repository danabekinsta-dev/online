<!DOCTYPE HTML>
<html>
	<head>
	<title>Footwear - Free Bootstrap 4 Template by Colorlib</title>
            @include('home.css')

	</head>
	<body>

	<div class="colorlib-loader"></div>

	<div id="page">
		@include('home.header')

        @if (session('message'))
            <div class="alert alert-info alert-dismissible" role="alert">
                <span>{{ session('message') }}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
            </div>
        @endif


        <div class="colorlib-product">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8 offset-sm-2 text-center colorlib-heading">
                        <h2>Saved Products</h2>
                    </div>
                </div>
                {{-- {{$saved}} --}}
                <div class="row row-pb-md">
                    @forelse ($saved as $save )
                    <div class="col-lg-3 mb-4 text-center">

                        <div class="product-entry border">
                            <a href="{{ route('descriptionProduct',$save->id) }}" class="prod-img">
                                <img src="{{ asset($save->img ? 'storage/product-img/'.$save->img : 'home/images/item-1.jpg') }}" class="img-fluid" alt="{{ $save->name }}" loading="lazy" decoding="async">
                            </a>

                            <div class="desc">
                                <h2><a href="{{ route('descriptionProduct', $save->id) }}">{{ $save->name }}</a></h2>
                                @if ($save->discount_price==NULL)
                                <span  class="price">${{ $save->price }}</span>
                                @else
                                <del>  <span  class="price">${{ $save->price }}</span></del>
                                <span class="price">${{ $save->discount_price }}</span>
                                @endif
                            </div>
                            <form action="{{ route('deleteFromSaved', $save->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-light border border-secondary py-2 icon-hover px-3" aria-label="Remove {{ $save->name }} from saved items">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
                                    </svg>
                                </button>
                            </form>
                        </div>

                    </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <p>Your saved list is empty.</p>
                        </div>
                    @endforelse
                </div>
                @if ($saved->hasPages())
                    <div class="row justify-content-center">
                        <div class="col-auto">{{ $saved->links() }}</div>
                    </div>
                @endif
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p><a href="{{ route('home') }}" class="btn btn-primary btn-lg">Shop All Products</a></p>
                    </div>
                </div>
            </div>
        </div>

        @include('home.footer')
	</div>

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="ion-ios-arrow-up"></i></a>
	</div>

    @include('home.js')

	</body>
</html>

