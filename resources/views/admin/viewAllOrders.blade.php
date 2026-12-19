<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->
<head>
  @include('admin.css')
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
        @include('admin.navbar')
      <div class="main-sidebar sidebar-style-2">
       @include('admin.sidebar')
      </div>
      <!-- Main Content -->
<div class="main-content">
    @if (Session::has('message'))

    <div class="alert alert-success alert-dismissible">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        {{-- <button type="button" class="btn-close" data-dismiss="alert" aria-label="close">&times;</button> --}}
        <strong>{{session()->get('message')}}</strong>
    </div>
    @endif
    <section class="section">
        <div class="section-body">
            <div class="col-10">
                <div class="card">
                    <div class="card-header">
                      <h4>All Orders</h4>
                      <div class="card-header-form">
                        <form action = "{{route('orderSearch')}}" method = "GET">
                          <div class="input-group">
                            <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" maxlength="100">
                            <div class="input-group-btn">
                              <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
                    @php
                        $i = $orders->firstItem() ?? 1;
                    @endphp
                    <div class="card-body p-0">
                      <div class="table-responsive">
                        <table class="table table-striped">
                          <tr>
                            <th>#</th>
                            <th>User Name</th>
                            <th>User Phone</th>
                            <th>User Email</th>
                            <th>User Address</th>
                            <th>Product Name</th>
                            <th>Product Price</th>
                            <th>Total Price</th>
                            <th>Product Quantity</th>
                            <th>Order Status</th>
                            <th>Image</th>
                            <th>Action</th>
                            <th>Invoice</th>
                          </tr>
                          @forelse ($orders as $order)

                          <tr>
                              <td>{{$i}}</td>
                              <td>{{$order->user_name}}</td>
                              <td>{{$order->phone}}</td>
                              <td>{{$order->email}} </td>
                              <td>{{$order->address}} </td>
                              <td>{{$order->product_name}}</td>
                              <td>{{$order->product_price}}</td>
                              <td>{{$order->total_price}}</td>
                              <td>{{$order->quantity}}</td>
                              <td>
                                <span class="badge badge-{{ $order->order_status === 'Accepted' ? 'success' : 'warning' }}">{{ $order->order_status }}</span>
                              </td>
                              <td>
                                  <img alt="{{ $order->product_name }}" src="{{ asset($order->img ? 'storage/product-img/'.$order->img : 'home/images/item-1.jpg') }}" width="85" loading="lazy" decoding="async">
                                </td>
                                <td>
                                  @if ($order->order_status === 'Accepted')
                                    <span class="text-muted">—</span>
                                  @else
                                    <form action="{{ route('updateStatus', $order->id) }}" method="POST">
                                      @csrf
                                      <button type="submit" class="btn btn-primary">Accept</button>
                                    </form>
                                  @endif
                                </td>
                                <td>
                                  @if ($order->order_status === 'Accepted')
                                    <a href="{{ route('pdf', $order->id) }}" class="badge btn-success" aria-label="Download invoice for {{ $order->product_name }}">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5"/>
                                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z"/>
                                      </svg>
                                    </a>
                                  @endif
                                </td>
                        </tr>
                        @php
                            $i++;
                        @endphp
                        @empty
                          <tr><td colspan="13" class="text-center py-4 text-muted">No orders found.</td></tr>
                        @endforelse
                      </table>
                    </div>
                  </div>
                </div>
                {{$orders->links()}}
            </div>
        </div>

</div>
</div>
</section>
</div>
  <!-- General JS Scripts -->

  @include('admin.js')
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->
</html>
