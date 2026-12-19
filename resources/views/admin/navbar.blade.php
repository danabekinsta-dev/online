<nav class="navbar navbar-expand-lg main-navbar sticky">
    <div class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li>
                <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn" aria-label="Toggle navigation">
                    <i data-feather="align-justify" aria-hidden="true"></i>
                </a>
            </li>
        </ul>
    </div>
    <ul class="navbar-nav navbar-right">
        <li class="nav-item d-flex align-items-center px-3">
            <a class="nav-link" href="{{ route('profile.show') }}">{{ Auth::user()->name }}</a>
        </li>
        <li class="nav-item d-flex align-items-center px-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link nav-link p-0">Log out</button>
            </form>
        </li>
    </ul>
</nav>
