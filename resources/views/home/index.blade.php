<!DOCTYPE HTML>
<html>
	<head>
	<title>Footwear — Online Store</title>
            @include('home.css')
        <link rel="stylesheet" href="{{ asset('home/css/animate.css') }}">
        <link rel="stylesheet" href="{{ asset('home/css/flexslider.css') }}">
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

        @include('home.slider')

        @include('home.colorlib-intro')

        @include('home.product')

        @include('home.colorlib-product')

        @include('home.colorlib-partner')

        @include('home.footer')
	</div>

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="ion-ios-arrow-up"></i></a>
	</div>

    @include('home.js', ['includeSlider' => true])

	</body>
</html>

