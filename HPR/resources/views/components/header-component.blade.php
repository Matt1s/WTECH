<body>
<header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-black">
            <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <img src="../images/logo.png" alt="logo" class="img-fluid" />
            </a>
            <button
                class="navbar-toggler ms-auto"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item dropdown">
                <a
                class="nav-link dropdown-toggle"
                href="#"
                id="for-men"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                >
                Pre mužov
                </a>
                <ul class="dropdown-menu" aria-labelledby="for-men">
                    @foreach($categoryMan as $category)
                        <li><a class="dropdown-item" href="#">{{ $category['name'] }}</a></li>
                    @endforeach
                </ul>
            </li>
            </ul>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item dropdown">
                <a
                class="nav-link dropdown-toggle"
                href="#"
                id="for-women"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                >
                Pre ženy
                </a>
                <ul class="dropdown-menu" aria-labelledby="for-women">
                    @foreach($categoryWoman as $category)
                        <li><a class="dropdown-item" href="#">{{ $category['name'] }}</a></li>
                    @endforeach
                </ul>
            </li>
            </ul>
            <div class="d-flex align-items-center gap-4">
            <div class="mt-3 space-y-1">
                @if (auth()->check())
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
                    @else
                    <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log In') }}
                    </x-responsive-nav-link>
                </form>
                @endif
            <!-- <div class="font-medium text-base ">{{ auth()->check() }}</div> -->
            </div>
            <a href="{{ route('login') }}">
                <img
                src="..\images\icons\user-alt.svg"
                alt="user icon"
                class="img-fluid"
                />
            </a>
            <a href="./cart.html">
                <img
                src="..\images\icons\cart.svg"
                alt="cart icon"
                class="img-fluid"
                />
            </a>
            </div>
        </div>
        </div>
    </nav>
    </header>