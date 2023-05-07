<body>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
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
                        <li><a class="dropdown-item" href="/category/{{$category['id']}}">{{ $category['name'] }}</a></li>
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
                        <li><a class="dropdown-item" href="/category/{{$category['id']}}">{{ $category['name'] }}</a></li>
                    @endforeach
                </ul>
            </li>
            </ul>
            <div class="d-flex align-items-center gap-4">
            <div id="search-form" class="search-form hidden">
                <input type="text" id="query">
                <button type="submit" onclick="submitSearch()">Search</button>
            </div>


                <a href='#' onclick="toggleSearch()">
                    <img 
                    src="..\images\icons\search.svg" 
                    alt="search icon" 
                    class="img-fluid"
                    />
                </a>

                @if (auth()->check())
                    @csrf
                    <a href="{{ route('profile') }}">
                    <img
                    src="..\images\icons\user-alt.svg"
                    alt="user icon"
                    class="img-fluid"
                    />
                @else
                    <a href="{{ route('login') }}">
                    <img
                    src="..\images\icons\user-alt.svg"
                    alt="user icon"
                    class="img-fluid"
                    />
                    </a>
                @endif

            <a id='cart' style="cursor:pointer;">
                <img
                src="..\images\icons\cart.svg"
                alt="cart icon"
                class="img-fluid"
                />
            </a>
            @if (auth()->check() && auth()->user()->role == 1)
                <a href="/admin" class="btn btn-primary">
                    Admin
                </a>
            @endif
            </div>
        </div>
        </div>
    </nav>
    </header>

    <style>
        .search-form {
            display: none;
        }

        .search-form.show {
            display: block;
        }
    </style>


   <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        function toggleSearch() {
            var searchForm = document.getElementById("search-form");
            searchForm.classList.toggle("show");
        }

        function submitSearch(){
            var query = document.getElementById("query").value;
            if (query.trim().length > 0){
                window.location.href = "/search/" + query;
            }
        }


        document.getElementById("cart").addEventListener("click", goToCart);
        
        function goToCart(){
            const logged = <?php echo json_encode(auth()->check()); ?>;
            console.log(logged);
            

            const cart = JSON.parse(localStorage.getItem('cart'));
            if(logged){
                window.location.href = "/cart";
                return;
            }
            if (cart == null || cart.length == 0){
                alert("Cart is empty");
                return;
            }

            
            console.log("testik");  
            console.log(cart);
            axios.post('/cart/guest',
            {
                cart: cart
            }
            ).then(function (response) {
                    console.log(response.data);
                    var queryString = '?data=' + JSON.stringify(response.data);
                      window.location.href = '/cart' + queryString;
                    
                
            }).catch(function (error) {
                console.log(error);
                alert("Something went wrong")
            });        
        }




    </script>