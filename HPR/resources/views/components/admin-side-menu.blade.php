<div class="sidemenu col-md-2">
    <div class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid" />
    </div>
    <ul>
        <li><a href="/admin/products"><i class="fas fa-box-open"></i>Products</a></li>
        <li><a href="/admin/categories"><i class="fas fa-list"></i>Categories</a></li>
        <li><a href="/admin/materials"><i class="fas fa-boxes"></i>Materials</a></li>
        <li><a href="/admin/brands"><i class="fas fa-tags"></i>Brands</a></li>
        <li><a href="/admin/users"><i class="fas fa-users"></i>Users</a></li>
        <li><a href="/admin/shippings"><i class="fas fa-shipping-fast"></i>Shipping methods</a></li>
        <li><a href="/admin/payments"><i class="fas fa-money-check-alt"></i>Payment methods</a></li>
        <li><a href="/admin/banners"><i class="fas fa-images"></i>Banners</a></li>
        <li><a href="/admin/orders"><i class="fas fa-shopping-cart"></i>Orders</a></li>
    </ul>
    <div class="buttons">
        <a href="/" class="btn btn-primary w-100">See shop</a>
        <form class="w-100 mt-2" method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="btn btn-danger w-100" href="route('logout')"
                    onclick="event.preventDefault();
                                this.closest('form').submit();">
                Logout
            </button>
        </form>
    </div>
</div>