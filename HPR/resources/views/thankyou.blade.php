@extends('layout')
@section('content')

    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <x-header/>

<div class="mt-5 d-flex  justify-content-center">

              
<div class="d-flex flex-column justify-content-center ">
  <h1 class="fw-bold text-center p-1">Ďakujeme za vytvorenie objednávky</h1>
  <div class="mt-3 align-self-center">
    <img src="./images/icons/cheers.svg" alt="arrow right" class="img-fluid " />
  </div>
 <h4 class="mt-3 fw-bold align-self-center text-center p-1">O jej priebehu budete informovaný emailom</h4>
 <a href="/" class="d-flex mt-5 text-uppercase w-50  btn btn-dark justify-content-between align-self-center text-center p-1" type="submit">
    Nakupovať ďalej
    <img src="./images/icons/chevron-right-figma.svg" alt="arrow right" class="img-fluid  " />
    </a>
     
  <img src="./images/icons/chevron-right-figma.svg" alt="arrow right" class="img-fluid  " />
  </button>
</div>
</div>

@endsection
