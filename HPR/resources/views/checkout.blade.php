@extends('layout')
@section('content')

    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <x-header/>

    <div class="m-4 cart-holder">
        @csrf
      <!-- KONTAKTNE UDAJE -->
      <div class="d-flex flex-column cart-kosik col-xs-12 col-lg-9">
        <h4 class="fw-bold text-uppercase">Kontaktné údaje</h2>
        <div class="input-group">
            <input type="text" name="fname" id="fname" class="form-control" placeholder="Meno" value="{{$user?->name ?? '' }}" required/>
            <input type="text" name="lname" id="lname" class="form-control" placeholder="Priezvisko" value="{{$user?->lastname ??  ''}}" required/>
        </div>
        <div class="input-group">
            <input type="number" name="tel" id="tel" class="form-control" placeholder="Tel. číslo" value="{{$user?->phone_number ??    ''}}" required/>
            <input type="email" name="email" id="email" class="form-control" placeholder="Emailová adresa" value="{{$user?->email ??  ''}}" required/>
        </div>
        <h4 class="fw-bold text-uppercase mt-3">Dodacie údaje</h2>
        <div class="input-group">
            <input type="text" name="street" id="street" class="form-control" placeholder="Ulica" value="{{$address?->street ??   ''}}" required/>
            <input type="number" name="number" id="number" class="form-control" placeholder="Číslo" value="{{$address?->number ??  ''}}" required/>
        </div>
        <div class="input-group">
            <input type="text" name="city" id="city" class="form-control" placeholder="Mesto" value="{{$address?->town ?? ''}}" required/>
            <input type="number" name="psc" id="psc" class="form-control" placeholder="PSČ" value="{{$address?->postcode ??  ''}}" required/>
        </div>
        <input type="text" name="country" id="country" class="form-control" placeholder="Krajina" value="{{$address?->country ?? ''}}" required/>
      </div>
      <div class="d-flex flex-column cart-summary-holder-with-shipping">
        <div class="cart-summary-holder">
            <h5 class="fw-bold text-uppercase">Spôsob dopravy</h2>
            <div class="cart-summary">
                @for($i = 0; $i < count($shippings); $i++)
                    <div
                    class="d-flex justify-content-between align-items-center cart-summary-price"
                    >
                    @if ($i == 0)
                        <input type="radio" name="shipping" id="courier" value="{{$shippings[$i]->id}}" checked/>
                    @else
                        <input type="radio" name="shipping" id="courier" value="{{$shippings[$i]->id}}"/>
                    @endif
                    <label for="shipping">{{$shippings[$i]->name}}</label>
                    <small class="text-muted">{{$shippings[$i]->price}}€</small>
                    </div>
                    <hr />
                @endfor
            </div>
        </div>      
        <div class="cart-summary-holder">
            <h5 class="fw-bold text-uppercase">Spôsob platby</h2>
            <div class="cart-summary">
            @for ($i = 0; $i < count($payments); $i++)
                <div
                class="d-flex justify-content-between align-items-center cart-summary-price"
            >
                @if ($i == 0)
                    <input type="radio" name="payment" id="card" value="{{$payments[$i]->id}}" checked/>
                @else
                <input type="radio" name="payment" id="card" value="{{$payments[$i]->id}}"/>
                @endif
                <label for="shipping">{{$payments[$i]->name}}</label>
                <small class="text-muted">+{{$payments[$i]->price}}€</small>
            </div>
            <hr />
                @endfor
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
      
            id="submit-checkout"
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

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>

document.getElementById("submit-checkout").addEventListener("click",submitCheckout);

function submitCheckout(){
    var fname = document.getElementById("fname").value;
    var lname = document.getElementById("lname").value;
    var tel = document.getElementById("tel").value;
    var email = document.getElementById("email").value;
    var street = document.getElementById("street").value;
    var number = document.getElementById("number").value;
    var city = document.getElementById("city").value;
    var psc = document.getElementById("psc").value;
    var country = document.getElementById("country").value;
    var shipping = document.querySelector('input[name="shipping"]:checked').value;
    var payment = document.querySelector('input[name="payment"]:checked').value;

    const cart = JSON.parse(localStorage.getItem('cart'));

    axios.post('/checkout', {
        fname: fname,
        lname: lname,
        tel: tel,
        email: email,
        street: street,
        number: number,
        city: city,
        psc: psc,
        country: country,
        shipping: shipping,
        payment: payment,
        cart: cart
    })
    .then(function (response) {
        console.log(response);
        removeFromLocalCart();
        window.location.href = "/thankyou";
    })
    .catch(function (error) {
        console.log(error);
    });
}





</script>

@endsection

