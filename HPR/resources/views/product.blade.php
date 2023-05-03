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

                                    @for ($i = 0; $i < count($products); $i++)
                                        <li>{{ $products[$i]['size'] }}</li>
                                    @endfor
                                    
                                

                                </ul>
                                @for ($i = 0; $i < count($products); $i++)
                                       <p class="product-id"  style="display:none"   >{{ $products[$i]['id'] }}</p>
                                @endfor

                            </div>
                        </div>

                        <div>
                            <p class="fw-bold">Cena</p>
                           
                           <p>{{ $products[0]['price'] }} €</p>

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

                    <div>
                       


                    <button type="button" class="btn btn-dark w-100 add-to-cart">Pridať do košíka <img src="..\images\icons\cart.svg" alt="cart icon"/></button> 
                </div>
            </div>
        </div>
    
        <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script>
            
            let index = 0;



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

            function getIndex(item) {
                return [].indexOf.call(item.parentNode.children, item);
            };


            //changing size
            document.querySelectorAll('.size-picker ul li').forEach(item => {
               
                item.addEventListener('click', event => {
                    index = getIndex(item);
                    console.log(index);
                    
                    // remove active class from all list items
                
                
                    document.querySelectorAll('.size-picker ul li').forEach(otherItem => {
                        otherItem.classList.remove('active');
                    });
                    // add active class to clicked list item
                    item.classList.add('active');
                });
            });


            //quantity picker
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


                let size = document.querySelector('.size-picker ul li.active')?.innerHTML;
                if (size == undefined) {
                    alert('Vyberte veľkosť');
                    return;
                }
                let quantity = document.querySelector('#quantity-input').value;
                
                // add item to cart
                // addToCart(product_id,size, quantity);
                console.log(index);


             
                var productIds = []
                 document.querySelectorAll('.product-id').forEach(item => {
                    // console.log(item.innerHTML);
                    productIds.push(item.innerHTML);
                });

                console.log("idecka: ",productIds);
          
      
                addToCart(productIds[index], size, quantity);
            });
            
            function addToCart(product_id, size, quantity) {
                
                console.log( product_id,  size, quantity)
            axios.post('/add-to-cart', {
            // Pass any data you want to send to the server
            productId: Number(product_id),
            size: Number(size),
            quantity: Number(quantity)
            })
            .then(function(response) {
            // Handle the response from the server
            console.log("response.data",response.data);
            
            if(response.data.success == true){
                alert("Produkt bol pridaný do košíka");
            }
            else
            {
                alert("Produkt sa nepodarilo pridať do košíka");
            }
            })
            .catch(function(error) {
            // Handle any errors that occurred during the request
            console.log(error);
             });
                
            }


            // swiper
            var swiper = new Swiper(".gallery-mobile", {
                pagination: {
                    el: ".swiper-pagination",
                },
            });




        </script>
        </div>
    </body>


@endsection