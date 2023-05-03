@extends('layout')
@section('content')


    <head>
        <title>
            HPR - šperky online
        </title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Bootstrap 5 CDN-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>    
    
         <!-- Link Swiper's CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />


        <link rel="stylesheet" href="{{ asset('css/product.css') }}">
        
        <link rel="stylesheet" href="./assets/css/main.css"/>
        <link rel="stylesheet" href="./assets/css/product.css"/>
        <script src="./script.js"></script>
      </head>
      <x-header />  
      <body>
        
        <div class="container-fluid my-1 my-md-5">
            <div class="row">
                <div class="col-xs-12 col-lg-6 gallery d-none d-md-flex">
                    <img src="..\images\products\product1.png" alt="product" class="img-fluid image-selected"/>
                    <div class="thumbnails">
                        <img src="..\images\products\product1.png" alt="product" class="img-fluid"/>
                        <img src="..\images\products\product2.png" alt="product" class="img-fluid"/>
                        <img src="..\images\products\product3.png" alt="product" class="img-fluid"/>
                        <img src="..\images\products\product4.png" alt="product" class="img-fluid"/>
                    </div>
                </div>
                <div class="col-xs-12 col-lg-6 gallery d-flex d-md-none">
                    <div class="swiper gallery-mobile">
                        <div class="swiper-wrapper">
                          <div class="swiper-slide"><img src="..\images\products\product1.png" alt="product" class="img-fluid"/></div>
                          <div class="swiper-slide"><img src="..\images\products\product2.png" alt="product" class="img-fluid"/></div>
                          <div class="swiper-slide"><img src="..\images\products\product3.png" alt="product" class="img-fluid"/></div>
                          <div class="swiper-slide"><img src="..\images\products\product4.png" alt="product" class="img-fluid"/></div>
                        </div>
                        <div class="swiper-pagination"></div>
                      </div>
                </div>
                <div class="col-xs-12 col-lg-6">
                    <h1 class="fw-bold my-3 mb-lg-5">OCEĽOVÉ POZLÁTENÉ 
                        NÁUŠNICE KRÍŽIK</h1>
                    <ul class="nav nav-tabs nav-justified">
                        <li class="nav-item">
                            <a class="nav-link active fw-bold" href="#popis">Popis produktu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="#atributy">Atribúty produktu</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="popis">
                            <p>
                                {{ $product_details->description }}
                            </p>
                        </div>        
                        <div class="tab-pane fade" id="atributy">
                            <p>Atributy ipsum dolor sit amet, consectetur adipiscing elit. 
                                Sed euismod, nisl nec ultricies lacinia, nisl nisl aliquet nisl, 
                                eget aliquet nisl nisl sit amet nisl. Sed euismod, nisl nec ultricies lacinia, 
                                nisl nisl aliquet nisl, eget aliquet nisl nisl sit amet nisl. Sed euismod, 
                                nisl nec ultricies lacinia, nisl nisl aliquet nisl, eget aliquet nisl nisl 
                                sit amet nisl.</p>
                        </div>
                    </div>  
                    <div class="row my-lg-5">
                        <div class="col-6">
                            <div class="size-picker">
                                <p class="fw-bold">Vyberte veľkosť</p>
                                <ul>
                                    <!-- <li>51</li>
                                    <li>53</li>
                                    <li>59</li>
                                    <li>72</li> -->

                                    @foreach($products as $product)
                                        <li>{{ $product['size'] }}</li>
                                    @endforeach


                                </ul>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="quantity-picker">
                                <p class="fw-bold">Vyberte množstvo</p>
                                <div class="input-group mb-3">
                                    <button class="btn btn-outline-secondary" type="button" id="quantity-minus">-</button>
                                    <input type="number" class="form-control" value="1" id="quantity-input">
                                    <button class="btn btn-outline-secondary" type="button" id="quantity-plus">+</button>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <button type="button" class="btn btn-dark w-100 add-to-cart">Pridať do košíka <img src="..\images\icons\cart.svg" alt="cart icon"/></button> 
                </div>
            </div>
        </div>
    
        <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
        <script>
            document.querySelectorAll('.nav-tabs .nav-link').forEach(item => {
                // display tab-pane which ID is equal to href attribute of clicked nav-link
                item.addEventListener('click', event => {
                    event.preventDefault();
                    document.querySelector(item.getAttribute('href')).classList.add('active');
                    document.querySelector(item.getAttribute('href')).classList.add('show');
                    // change active class of clicked nav-link
                    document.querySelectorAll('.nav-tabs .nav-link').forEach(otherItem => {
                        otherItem.classList.remove('active');
                    });
                    item.classList.add('active');
                    // hide all other tab-panes
                    document.querySelectorAll('.tab-pane').forEach(otherItem => {
                        if (otherItem.id != item.getAttribute('href').replace('#', '')) {
                            otherItem.classList.remove('active');
                            otherItem.classList.remove('show');
                        }
                    });
                });  
            });

            document.querySelectorAll('.size-picker ul li').forEach(item => {
                item.addEventListener('click', event => {
                    // remove active class from all list items
                    document.querySelectorAll('.size-picker ul li').forEach(otherItem => {
                        otherItem.classList.remove('active');
                    });
                    // add active class to clicked list item
                    item.classList.add('active');
                });
            });

            document.querySelectorAll('.quantity-picker button').forEach(item => {
                item.addEventListener('click', event => {
                    // get value of quantity input
                    let quantity = document.querySelector('#quantity-input').value;
                    // if clicked button is minus and quantity is greater than 1, decrease quantity by 1
                    if (item.id == 'quantity-minus' && quantity > 1) {
                        document.querySelector('#quantity-input').value = quantity - 1;
                    }
                    // if clicked button is plus, increase quantity by 1
                    if (item.id == 'quantity-plus') {
                        document.querySelector('#quantity-input').value = parseInt(quantity) + 1;
                    }
                });
            });

            document.querySelectorAll('.thumbnails img').forEach(item => {
                item.addEventListener('click', event => {
                    // get src attribute of clicked image
                    let src = item.getAttribute('src');
                    // set src attribute of main image to clicked image
                    document.querySelector('.image-selected').setAttribute('src', src);
                });
            });

            document.querySelector('.add-to-cart').addEventListener('click', event => {
                // get size and quantity
                let size = document.querySelector('.size-picker ul li.active').innerHTML;
                let quantity = document.querySelector('#quantity-input').value;
                // add item to cart
                addToCart(size, quantity);
            });

            function addToCart(size, quantity) {
                // get cart from local storage
                let cart = JSON.parse(localStorage.getItem('cart'));
                // if cart is empty, create new cart
                if (cart == null) {
                    cart = [];
                }
                // add new item to cart
                cart.push({
                    'id': 1,
                    'size': size,
                    'quantity': quantity
                });
                // save cart to local storage
                localStorage.setItem('cart', JSON.stringify(cart));
            }

            var swiper = new Swiper(".gallery-mobile", {
                pagination: {
                    el: ".swiper-pagination",
                },
            });




        </script>
        </div>
    </body>


@endsection