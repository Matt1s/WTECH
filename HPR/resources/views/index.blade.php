@extends('layout')
@section('content')
<link rel="stylesheet" href="{{ asset('css/homepage.css') }}">
<x-header />
<div class="w-100 my-4">
    <div class="swiper banners">
    <div class="swiper-wrapper">
        <div class="swiper-slide">Slide 1</div>
        <div class="swiper-slide">Slide 2</div>
        <div class="swiper-slide">Slide 3</div>
        <div class="swiper-slide">Slide 4</div>
        <div class="swiper-slide">Slide 5</div>
        <div class="swiper-slide">Slide 6</div>
        <div class="swiper-slide">Slide 7</div>
        <div class="swiper-slide">Slide 8</div>
        <div class="swiper-slide">Slide 9</div>
    </div>
    <div class="swiper-pagination"></div>
    </div>

    <div class="container-fluid">
    <h1 class="text-center text-black fw-bold my-4">Bestsellery</h1>

    <div class="swiper featured-products">
        <div class="swiper-wrapper">
        <div class="swiper-slide product">
            <img src="./images/products/product.png" alt="Produkt">
            <a href="#" class="text-decoration-none text-black">
            <div class="product-description">
                <h2>
                OCEĽOVÉ POZLÁTENÉ NÁUŠNICE KRÍŽIK
                </h2>
                <p class="price">
                29,00 €
                </p>
            </div>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        <div class="swiper-slide product">
            <img src="./images/products/product.png" alt="Produkt">
            <a href="#" class="text-decoration-none text-black">
            <div class="product-description">
                <h2>
                OCEĽOVÉ POZLÁTENÉ NÁUŠNICE KRÍŽIK
                </h2>
                <p class="price">
                29,00 €
                </p>
            </div>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        <div class="swiper-slide product">
            <img src="./images/products/product.png" alt="Produkt">
            <a href="#" class="text-decoration-none text-black">
            <div class="product-description">
                <h2>
                OCEĽOVÉ POZLÁTENÉ NÁUŠNICE KRÍŽIK
                </h2>
                <p class="price">
                29,00 €
                </p>
            </div>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        <div class="swiper-slide product">
            <img src="./images/products/product.png" alt="Produkt">
            <a href="#" class="text-decoration-none text-black">
            <div class="product-description">
                <h2>
                OCEĽOVÉ POZLÁTENÉ NÁUŠNICE KRÍŽIK
                </h2>
                <p class="price">
                29,00 €
                </p>
            </div>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        <div class="swiper-slide product">
            <img src="./images/products/product.png" alt="Produkt">
            <a href="#" class="text-decoration-none text-black">
            <div class="product-description">
                <h2>
                OCEĽOVÉ POZLÁTENÉ NÁUŠNICE KRÍŽIK
                </h2>
                <p class="price">
                29,00 €
                </p>
            </div>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        <div class="swiper-slide product">
            <img src="./images/products/product.png" alt="Produkt">
            <a href="#" class="text-decoration-none text-black">
            <div class="product-description">
                <h2>
                OCEĽOVÉ POZLÁTENÉ NÁUŠNICE KRÍŽIK
                </h2>
                <p class="price">
                29,00 €
                </p>
            </div>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        <div class="swiper-slide product">
            <img src="./images/products/product.png" alt="Produkt">
            <a href="#" class="text-decoration-none text-black">
            <div class="product-description">
                <h2>
                OCEĽOVÉ POZLÁTENÉ NÁUŠNICE KRÍŽIK
                </h2>
                <p class="price">
                29,00 €
                </p>
            </div>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>

    <div class="d-flex container mt-5 mx-auto flex-column flex-sm-row">
        <div class="col-xs-12 col-sm-6 col-md-6 pe-sm-2 pe-md-4">
        <h3 class="text-center fw-bold">PRE ŽENY</h3>
        <!-- grid 2 columns-->
        <div class="d-grid categories">
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        </div>  
        <div class="col-xs-12 col-sm-6 col-md-6 ps-sm-2 ps-md-4">
        <h3 class="text-center fw-bold mt-4 mt-sm-0">PRE MUŽOV</h3>
        <!-- grid 2 columns-->
        <div class="d-grid categories">
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
            <a href="#" class="text-decoration-none text-black category d-flex">
            <img src="./images/icons/ring.svg" alt="necklace" class="img-fluid">
            <h4>PRSTENE</h4>
            <img src="./images/icons/chevron-right.svg" alt="arrow right" class="img-fluid">
            </a>
        </div>
        </div>  
    </div>
    </div>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
        
        <!-- Initialize Swiper -->
        <script>
          var swiper = new Swiper(".banners", {
            slidesPerView: 2.2,
            spaceBetween: 30,
            loop: true,
            autoplay: {
              delay: 2500,
              disableOnInteraction: true,
            },
            pagination: {
              el: ".swiper-pagination",
              clickable: true,
            },
            breakpoints: {
              320: {
                slidesPerView: 1,
                spaceBetween: 10,
              },
              640: {
                slidesPerView: 1.5,
                spaceBetween: 20,
              },
              1366: {
                slidesPerView: 2.2,
                spaceBetween: 30,
              },
            },
          });

          var swiperBestsellers = new Swiper(".featured-products", {
            slidesPerView: 5,
            spaceBetween: 30,
            pagination: {
              el: ".swiper-pagination",
              clickable: true,
            },
            breakpoints: {
              320: {
                slidesPerView: 1,
                spaceBetween: 10,
              },
              400: {
                slidesPerView: 1.2,
                spaceBetween: 20,
              },
              420: {
                slidesPerView: 1.5,
                spaceBetween: 30,
              },
              500: {
                slidesPerView: 2,
                spaceBetween: 30,
              },
              768: {
                slidesPerView: 3,
                spaceBetween: 30,
              },
              1024: {
                slidesPerView: 4,
                spaceBetween: 40,
              },
              1366: {
                slidesPerView: 5,
                spaceBetween: 50,
              },
            },
          });
        </script>
@endsection
