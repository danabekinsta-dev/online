<main class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Store dashboard</h1>
        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                <a href="{{ route('productIndex') }}" class="text-decoration-none">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary"><i data-feather="package"></i></div>
                        <div class="card-wrap">
                            <div class="card-header"><h4>Products</h4></div>
                            <div class="card-body">{{ number_format($stats['products']) }}</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                <a href="{{ route('categoryIndex') }}" class="text-decoration-none">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-info"><i data-feather="grid"></i></div>
                        <div class="card-wrap">
                            <div class="card-header"><h4>Categories</h4></div>
                            <div class="card-body">{{ number_format($stats['categories']) }}</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                <a href="{{ route('viewAllOrders') }}" class="text-decoration-none">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success"><i data-feather="shopping-bag"></i></div>
                        <div class="card-wrap">
                            <div class="card-header"><h4>Orders</h4></div>
                            <div class="card-body">{{ number_format($stats['orders']) }}</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                <a href="{{ route('viewAllOrders') }}" class="text-decoration-none">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning"><i data-feather="clock"></i></div>
                        <div class="card-wrap">
                            <div class="card-header"><h4>Processing orders</h4></div>
                            <div class="card-body">{{ number_format($stats['pendingOrders']) }}</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Recent orders</h4>
                        <a href="{{ route('viewAllOrders') }}" class="btn btn-primary">View all orders</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Order</th>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentOrders as $order)
                                        <tr>
                                            <td>#{{ $order->id }}</td>
                                            <td>{{ $order->user_name }}</td>
                                            <td>{{ $order->product_name }}</td>
                                            <td>{{ $order->quantity }}</td>
                                            <td>${{ number_format((float) $order->total_price, 2) }}</td>
                                            <td>
                                                <span class="badge badge-{{ $order->order_status === 'Accepted' ? 'success' : 'warning' }}">
                                                    {{ $order->order_status }}
                                                </span>
                                            </td>
                                            <td>{{ optional($order->created_at)->format('Y-m-d') ?? '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">No orders yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
