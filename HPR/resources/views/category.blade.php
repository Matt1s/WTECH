@extends('layout')
@section('content')

<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<x-header />
<div class="container-fluid row my-5 category-container">
            <div class="col-lg-3 col-xl-2 filter" id="filter">
                <div class="filter-group">
                    <p>CENA</p>
                    <!-- slider input range 2 dots -->
                    <!-- https://stackoverflow.com/questions/4753946/html-slider-with-two-inputs-possible -->
                    <section class="range-slider price">
                        <span class="rangeValues">{{$min_price}}</span>
                        <input value="<?php $min_price ?>" min="<?php $min_price ?>" max="<?php $max_price ?>" step="10" type="range">
                        <input value="<?php $max_price ?>" min="<?php $min_price ?>" max="<?php $max_price ?>" step="10" type="range">
                    </section>
                </div>
                <div class="filter-group">
                    <p>MATERIÁL</p>
                    <!-- checkboxes 2 columns 3 rows -->
                    <div class="filter-checkboxes">
                        @foreach($materials as $material)
                        <div class="checkbox-wrapper">
                            <input type="checkbox" for="material" name="material" value="{{ $material }}">
                            <label for="material">{{ $material }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="filter-group">
                    <p>ZNAČKA</p>
                    <!-- checkboxes 2 columns 3 rows -->
                    <div class="filter-checkboxes">
                        @foreach($brands as $brand)
                        <div class="checkbox-wrapper">
                            <input type="checkbox" for="brand" name="brand" value="{{ $brand }}">
                            <label for="brand">{{ $brand }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="filter-group">
                    <p>VEĽKOSŤ</p>
                    <section class="range-slider size">
                        <span class="rangeValues">{{ $min_size }} - {{ $max_size }}</span>
                        <input value="<?php $min_size ?>" min="<?php $min_size ?>" max="<?php $max_size ?>" type="range">
                        <input value="<?php $max_size ?>" min="<?php $min_size ?>" max="<?php $max_size ?>" type="range">
                    </section>
                </div>
            </div>

            <div class="col-lg-9 col-xl-10 row category-contents ms-ml-2">
                <div class="row my-2 w-100 p-0">
                    <div class="col-sm-12 col-xl-8 p-0 ps-lg-3">
                        <h1 class="fw-bold display-3">Mužské prstene</h1>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam vulputate ante eget risus maximus, 
                            a viverra libero condimentum. Maecenas luctus, nisi tempor hendrerit tempus, sem sapien bibendum leo, 
                            tincidunt accumsan nulla nunc vel orci.</p>
                            
                    </div>
                    <div class="col-sm-12 col-xl-4 d-flex align-items-end justify-content-end ordering">
                        <!-- SORT -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                            <button class="btn btn-outline-secondary" type="button">Zoradiť podľa</button>
                            </div>
                            <select class="custom-select" id="inputGroupSelect03">
                            <option selected value="1">popularita</option>
                            <option value="2">novinky</option>
                            <option value="3">najlacnejšie</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="products-grid ps-lg-3">
                    @foreach ($products as $product)
                        <div class="product">
                          	<img src="..\images\products\product.png" alt="Produkt">
                           
							<a href="http://127.0.0.1:8000/product/{{$product['id']}}" class="text-decoration-none text-black">
                                <div class="product-description">
                                    <h2>{{ $product['name'] }}</h2>
                                    <p class="price">{{ $product['price'] }}€</p>
                                </div>
								<img src="..\images\icons\chevron-right.svg" alt="arrow right" class="img-fluid">
                            </a>
                        </div>
                        @endforeach
                </div>
                <button class="btn-show-filter btn btn-dark">Zobraziť filter</button>
                <!-- pagination -->
                <div class="pagination">
                    <a href="#"><img src="..\images\icons\chevron-right.svg" alt="arrow left" class="img-fluid" style="transform:rotate(180deg)"></a>
                    <a href="#" class="active">1</a>
                    <a href="#">2</a>
                    <a href="#">...</a>
                    <a href="#">5</a>
                    <a href="#"><img src="..\images\icons\chevron-right.svg" alt="arrow right" class="img-fluid"></a>
                </div>
            </div>
        </div>
        <script>
            function getVals(){
                    // Get slider values
                    var parent = this.parentNode;
                    var slides = parent.getElementsByTagName("input");
                    var slide1 = parseFloat( slides[0].value );
                    var slide2 = parseFloat( slides[1].value );
                    // Neither slider will clip the other, so make sure we determine which is larger
                    if(slide1 > slide2){ 
                        var tmp = slide2; slide2 = slide1; slide1 = tmp; 
                    }
                    
                    var displayElement = parent.getElementsByClassName("rangeValues")[0];
                        console.log(displayElement.parentNode);
                    var parentNode = displayElement.parentNode;
                    if(parentNode.classList.contains("size")){
                        displayElement.innerHTML = slide1 + " - " + slide2;
                    } else if(parentNode.classList.contains("price")){
                        displayElement.innerHTML = slide1 + "€ - " + slide2 + "€";
                    }
                }

                window.onload = function(){
                // Initialize Sliders
                var sliderSections = document.getElementsByClassName("range-slider");
                    for( var x = 0; x < sliderSections.length; x++ ){
                        var sliders = sliderSections[x].getElementsByTagName("input");
                        for( var y = 0; y < sliders.length; y++ ){
                        if( sliders[y].type ==="range" ){
                            /*sliders[y].oninput = getVals*/;
                            // Manually trigger event first time to display values
                            sliders[y].oninput();
                        }
                        }
                    }
                }
                var filterShown = false;
                var filter = document.querySelector("#filter");
                var filterToggleBtn = document.querySelector(".btn-show-filter");

                // create element blocker and append it to body
                var blocker = document.createElement("div");
                blocker.classList.add("blocker");
                document.body.appendChild(blocker);

                filterToggleBtn.addEventListener("click", function(){
                    if(filterShown){
                        filter.classList.remove("show");
                        blocker.classList.remove("show");
                        filterShown = false;
                        filterToggleBtn.innerHTML = "Zobraziť filter";
                    } else {
                        filter.classList.add("show");
                        blocker.classList.add("show");
                        filterShown = true;
                        filterToggleBtn.innerHTML = "Skryť filter";
                    }
                });

               


        </script>
@endsection