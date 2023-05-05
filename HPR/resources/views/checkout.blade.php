@extends('layout')
@section('content')

    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <x-header/>

    <div class="m-4 cart-holder">
      <!-- KONTAKTNE UDAJE -->
      <div class="d-flex flex-column cart-kosik col-xs-12 col-lg-9">
        <h4 class="fw-bold text-uppercase">Kontaktné údaje</h2>
        <div class="input-group">
            <input type="text" name="fname" id="fname" class="form-control" placeholder="Meno" value="{{$user?->name ? $user->name :  ''}}"/>
            <input type="text" name="lname" id="lname" class="form-control" placeholder="Priezvisko"  />
        </div>
        <div class="input-group">
            <input type="tel" name="tel" id="tel" class="form-control" placeholder="Tel. číslo"  />
            <input type="email" name="email" id="email" class="form-control" placeholder="Emailová adresa" value="{{$user?->email ? $user->email :  ''}}" />
        </div>
        <h4 class="fw-bold text-uppercase mt-3">Dodacie údaje</h2>
        <div class="input-group">
            <input type="text" name="street" id="street" class="form-control" placeholder="Ulica" />
            <input type="text" name="number" id="number" class="form-control" placeholder="Číslo" />
        </div>
        <div class="input-group">
            <input type="text" name="city" id="city" class="form-control" placeholder="Mesto" />
            <input type="text" name="psc" id="psc" class="form-control" placeholder="PSČ" />
        </div>
        <input type="text" name="country" id="country" class="form-control" placeholder="Krajina" />
      </div>
      <div class="d-flex flex-column cart-summary-holder-with-shipping">
        <div class="cart-summary-holder">
            <h5 class="fw-bold text-uppercase">Spôsob dopravy</h2>
            <div class="cart-summary">
            <div
                class="d-flex justify-content-between align-items-center cart-summary-price"
            >
                <input type="radio" name="shipping" id="courier" />
                <label for="shipping">Kuriér</label>
                <small class="text-muted">4.50€</small>
            </div>
            <hr />
            <div
                class="d-flex justify-content-between align-items-center cart-summary-price"
            >
                <input type="radio" name="shipping" id="packeta" />
                <label for="shipping">Zásielkovňa</label>
                <small class="text-muted">3.20€</small>
            </div>
            <hr />
            <div
                class="d-flex justify-content-between align-items-center cart-summary-price"
            >
                <input type="radio" name="shipping" id="post" />
                <label for="shipping">Pošta</label>
                <small class="text-muted">5.20€</small>
            </div>
            <hr />
            <div
            class="d-flex justify-content-between align-items-center cart-summary-price"
        >
            <input type="radio" name="shipping" id="free" />
            <label for="shipping">Doprava zdarma</label>
            <small class="text-muted">0€</small>
        </div>
            </div>
        </div>      
        <div class="cart-summary-holder">
            <h5 class="fw-bold text-uppercase">Spôsob platby</h2>
            <div class="cart-summary">
            <div
                class="d-flex justify-content-between align-items-center cart-summary-price"
            >
                <input type="radio" name="payment" id="card" />
                <label for="shipping">Platba online</label>
                <small class="text-muted">+0€</small>
            </div>
            <hr />
            <div
                class="d-flex justify-content-between align-items-center cart-summary-price">
                <input type="radio" name="payment" id="bank" />
                <label for="shipping">Platba prevodom</label>
                <small class="text-muted">+0€</small>
                
            </div>
            <hr />
            <div
                class="d-flex justify-content-between align-items-center cart-summary-price"
            >
                <input type="radio" name="payment" id="cash" />
                <label for="shipping">Dobierka</label>
                <small class="text-muted">+1€</small>
            </div>
            </div>
        </div>   
        <div class="cart-summary-holder">
            <h5 class="fw-bold text-uppercase">Sumár objednávky</h2>
            <div class="cart-summary">
            <div
                class="d-flex justify-content-between align-items-center cart-summary-price"
            >
                <p>Tovar</p>
                <p>{{$price_not_dph}}€</p>
            </div>
            <hr />
            <div class="d-flex justify-content-between cart-summary-price">
                <p>DPH</p>
                <p>{{$dph}}€</p>
            </div>
            <hr />
            <div class="d-flex justify-content-between cart-total">
                <p class="fw-bold">SPOLU</p>
                <p class="fw-bold">{{$total_price}}€</p>
            </div>
            </div>
            <button
            class="d-flex text-uppercase btn btn-dark justify-content-between align-items-center cart-summary-button"
            type="submit"
            >
            objednať
            <img
                src="./images/icons/chevron-right-figma.svg"
                alt="arrow right"
                class="img-fluid"
            />
            </button>
        </div>
      </div>   
    </div>

@endsection

