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
                            <input type="checkbox" for="material" name="material" onclick="addFilter('material', '{{ $material }}')" value="{{ $material }}">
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
                            <input type="checkbox" for="brand" name="brand" onclick="addFilter('brand' , '{{ $brand }}')" value="{{ $brand }}">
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
                        <h1 class="fw-bold display-3">{{ $category->name }}</h1>
                        <!--p>TU BY MAL BYT DESCRIPTION ALE NIE JE V MODELI</p-->
                            
                    </div>
                    <div class="col-sm-12 col-xl-4 d-flex align-items-end justify-content-end ordering">
                        <!-- SORT -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                            <button class="btn btn-outline-secondary" type="button">Zoradiť podľa</button>
                            </div>
                            <select class="custom-select" name="order" onchange="addFilter('order', this.value)">
                                <option selected value="popularity">popularita</option>
                                <option value="newest">novinky</option>
                                <option value="cheapest">najlacnejšie</option>
                                <option value="most-expensive">najdrahšie</option>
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

                // pagination 
                var pages = {{ $pages }};
                console.log("pages:" + pages);

                // get page number from URL
                var url = window.location.href;
                url = decodeURIComponent(url);
                var pageActive = url.split("page=")[1];
                if(pageActive != undefined){
                    pageActive = pageActive.split("&")[0];
                    console.log("page:" + pageActive);
                } else {
                    pageActive = 1;
                }

                for(var i = 1; i <= pages; i++){
                    if(i == pageActive){
                        var pagination = document.querySelector(".pagination");
                        var a = document.createElement("a");
                        a.href = "#";
                        a.classList.add("active");
                        a.innerHTML = i;
                        pagination.appendChild(a);
                    } else {
                        var pagination = document.querySelector(".pagination");
                        var a = document.createElement("a");
                        a.href = buildURL("page", i, true)
                        a.innerHTML = i;
                        pagination.appendChild(a);
                    }
                }



                // Check input[type=checkbox] by finding ? or & Material= in URL, divided by comma
                var url = window.location.href;
                url = decodeURIComponent(url);
                var allMaterials = url.split("material=")[1];
                if(allMaterials != undefined){
                    var materials = allMaterials.split("&")[0].split(",");
                    var checkboxes = document.querySelectorAll("input[name=material]");
                    for(var i = 0; i < checkboxes.length; i++){
                        for(var j = 0; j < materials.length; j++){
                            if(checkboxes[i].value == materials[j]){
                                checkboxes[i].checked = true;
                            }
                        }
                    }
                }

                var allBrands = url.split("brand=")[1];
                if(allBrands != undefined){
                    var brands = allBrands.split("&")[0].split(",");
                    var checkboxes = document.querySelectorAll("input[name=brand]");
                    for(var i = 0; i < checkboxes.length; i++){
                        for(var j = 0; j < brands.length; j++){
                            if(checkboxes[i].value == brands[j]){
                                checkboxes[i].checked = true;
                            }
                        }
                    }
                }

                // Initialize Sliders
                var sliderSections = document.getElementsByClassName("range-slider");
                for( var x = 0; x < sliderSections.length; x++ ){
                    var sliders = sliderSections[x].getElementsByTagName("input");
                    for( var y = 0; y < sliders.length; y++ ){
                        if( sliders[y].type ==="range" ){
                            /*sliders[y].oninput = getVals*/;
                            // Manually trigger event first time to display values
                            //sliders[y].oninput();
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

            function buildURL(inputName, inputValue, add){
                var url = window.location.href;
                url = decodeURIComponent(url);
                if(inputName == 'order'){
                    if(url.indexOf("order=") == -1){
                        if(url.indexOf("?") == -1){
                            return url + "?order=" + inputValue;
                        } else {
                            return url + "&order=" + inputValue;
                        }
                    } else {
                        // replace old value with new one
                        var urlSplit = url.split("order=");
                        var urlParams = urlSplit[1].split("&");
                        if(urlParams[1] != undefined){
                            urlParams[0] = inputValue +'&'+ urlParams[1];
                        } else {
                            urlParams[0] = inputValue;
                        }
                        return urlSplit[0] + "order=" + urlParams[0];
                    }
                }
                if(inputName == 'page'){
                    if(url.indexOf("page=") == -1){
                        if(url.indexOf("?") == -1){
                            return url + "?page=" + inputValue;
                        } else {
                            return url + "&page=" + inputValue;
                        }
                    } else {
                        // replace old value with new one
                        var urlSplit = url.split("page=");
                        var urlParams = urlSplit[1].split("&");
                        if(urlParams[1] != undefined){
                            urlParams[0] = inputValue +'&'+ urlParams[1];
                        } else {
                            urlParams[0] = inputValue;
                        }
                        return urlSplit[0] + "page=" + urlParams[0];
                    }
                }
                if(add){
                    if(url.indexOf("?") != -1){
                        var urlSplit = url.split("?");
                        var urlParams = urlSplit[1].split("&");
                        var newUrl = urlSplit[0] + "?";
                        var found = false;
                        for(var i = 0; i < urlParams.length; i++){
                            var param = urlParams[i].split("=");
                            if(param[0] == inputName){
                                found = true;
                                // join inputValue with other values of the same inputName (divided by comma)
                                param[1] += "," + inputValue;
                                // replace old value with new one
                                urlParams[i] = param[0] + "=" + param[1];
                            }
                        }
                        if(!found){
                            urlParams.push(inputName + "=" + inputValue);
                        }
                        for(var i = 0; i < urlParams.length; i++){
                            if(i != 0){
                                newUrl += "&";
                            }
                            newUrl += urlParams[i];
                        }
                        return newUrl;
                    } else {
                        return url + "?" + inputName + "=" + inputValue;
                    }
                } else {
                    // remove inputValue from URL
                    var urlSplit = url.split("?");
                    var urlParams = urlSplit[1].split("&");
                    var newUrl = urlSplit[0] + "?";
                    for(var i = 0; i < urlParams.length; i++){
                        var param = urlParams[i].split("=");
                        if(param[0] == inputName){
                            var values = param[1].split(",");
                            var newValues = [];
                            for(var j = 0; j < values.length; j++){
                                if(values[j] != inputValue){
                                    newValues.push(values[j]);
                                }
                            }
                            if(newValues.length > 0){
                                newUrl += param[0] + "=" + newValues[0];
                                for(var j = 1; j < newValues.length; j++){
                                    newUrl += "," + newValues[j];
                                }
                            }
                        } else {
                            newUrl += param[0] + "=" + param[1];
                        }
                        if(i != urlParams.length - 1){
                            newUrl += "&";
                        }
                    }

                    // if there is nothing after ? in URL, remove ?
                    if(newUrl[newUrl.length - 1] == "?"){
                        newUrl = newUrl.substring(0, newUrl.length - 1);
                    }

                    return newUrl;
                }
            }

            function addFilter(inputName,valueName) {
                // get value of the checkbox clicked

                console.log(inputName, valueName)
                var nameInputs = document.querySelectorAll(`input[name="${inputName}"`);


                let clickedMaterial = null;

                if(inputName !== "order"){
                    for(var i = 0; i < nameInputs.length; i++) {
                        if(nameInputs[i].value == valueName) {
                            nameInputs.checked = !nameInputs.checked;
                            clickedMaterial = nameInputs[i];
                        }
                    }

                    console.log(clickedMaterial.checked)
                }

                if(inputName=="order" || clickedMaterial.checked ) {
                    // add new material to URL
                    window.location.href = buildURL(inputName, valueName, true);
                } else {
                    window.location.href = buildURL(inputName, valueName, false);
                }
            }


        </script>
@endsection