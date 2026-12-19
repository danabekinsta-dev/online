<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <a href="{{ route('dash') }}"><span class="logo-name">Footwear</span></a>
    </div>
    <ul class="sidebar-menu">
        <li class="menu-header">Store</li>
        <li class="{{ request()->routeIs('dash') ? 'active' : '' }}">
            <a href="{{ route('dash') }}" class="nav-link">
                <i data-feather="home" aria-hidden="true"></i><span>Dashboard</span>
            </a>
        </li>
        <li class="{{ request()->routeIs('productIndex', 'productAdd', 'productEdit', 'productSearch') ? 'active' : '' }}">
            <a href="{{ route('productIndex') }}" class="nav-link">
                <i data-feather="package" aria-hidden="true"></i><span>Products</span>
            </a>
        </li>
        <li class="{{ request()->routeIs('categoryIndex', 'categoryAdd', 'categoryEdit') ? 'active' : '' }}">
            <a href="{{ route('categoryIndex') }}" class="nav-link">
                <i data-feather="grid" aria-hidden="true"></i><span>Categories</span>
            </a>
        </li>
        <li class="{{ request()->routeIs('viewAllOrders', 'orderSearch') ? 'active' : '' }}">
            <a href="{{ route('viewAllOrders') }}" class="nav-link">
                <i data-feather="shopping-bag" aria-hidden="true"></i><span>Orders</span>
            </a>
        </li>
    </ul>
</aside>
