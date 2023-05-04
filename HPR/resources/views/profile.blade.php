@extends('layout')
@section('content')

<x-header />

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<div class="m-4 cart-holder">
    <div class="d-flex flex-column cart-kosik col-xs-12 col-lg-9">
        <h4 class="fw-bold text-uppercase">Kontaktné údaje</h2>
        <div class="input-group">
            @if ($user['name'] != null)
                <input type="text" name="fname" id="fname" class="form-control" value="{{$user['name']}}" />
            @else
                <input type="text" name="fname" id="fname" class="form-control" placeholder="Meno" />
            @endif
            @if ($user['lastname'] != null)
                <input type="text" name="lname" id="lname" class="form-control" value="{{$user['lastname']}}" />
            @else
                <input type="text" name="lname" id="lname" class="form-control" placeholder="Priezvisko" />
            @endif
        </div>
        <div class="input-group">
            @if ($user['phone_number'] != null)
                <input type="number" name="tel" id="tel" class="form-control" value="{{$user['phone_number']}}" />
            @else
                <input type="number" name="tel" id="tel" class="form-control" placeholder="Tel. číslo" />
            @endif
            @if ($user['email'] != null)
                <input type="email" name="email" id="email" class="form-control" value="{{$user['email']}}" />
            @else
                <input type="email" name="email" id="email" class="form-control" placeholder="Email" />
            @endif
        </div>
        <h4 class="fw-bold text-uppercase mt-3">Dodacie údaje</h2>
        <div class="input-group">
            @if ($address['street'] != null)
                <input type="text" name="street" id="street" class="form-control" value="{{$address['street']}}" />
            @else
                <input type="text" name="street" id="street" class="form-control" placeholder="Ulica" />
            @endif
            @if ($address['number'] != null)
                <input type="text" name="number" id="number" class="form-control" value="{{$address['number']}}" />
            @else
                <input type="text" name="number" id="number" class="form-control" placeholder="Číslo" />
            @endif
        </div>
        <div class="input-group">
            @if ($address['town'] != null)
                <input type="text" name="city" id="city" class="form-control" value="{{$address->town}}" />
            @else
                <input type="text" name="city" id="city" class="form-control" placeholder="Mesto" />
            @endif
            @if ($address['postcode'] != null)
                <input type="number" name="psc" id="psc" class="form-control" value="{{$address['postcode']}}" />
            @else
                <input type="number" name="psc" id="psc" class="form-control" placeholder="PSČ" />
            @endif
        </div>
        @if ($address['country'] != null)
            <input type="text" name="country" id="country" class="form-control" value="{{$address['country']}}" />
        @else
            <input type="text" name="country" id="country" class="form-control" placeholder="Krajina" />
        @endif
        </div>

            <!-- KONTAKTNE UDAJE -->
            <div class="col-xs-12 col-lg-3 d-flex flex-column justify-content-end gap-1 tablist-profile">
        <button class="btn btn-primary" onclick="save()">Uložiť</button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="btn btn-danger" href="route('logout')"
                    onclick="event.preventDefault();
                                this.closest('form').submit();">
                Odhlásiť sa
            </button>
        </form>
        <script>
            function save(){
                name = document.getElementById("fname").value;
                lastname = document.getElementById("lname").value;
                phone_number = document.getElementById("tel").value;
                email = document.getElementById("email").value;
                street = document.getElementById("street").value;
                number = document.getElementById("number").value;
                town = document.getElementById("city").value;
                postcode = document.getElementById("psc").value;
                country = document.getElementById("country").value;
                
                axios.post('/profile', {
                    name: name,
                    lastname: lastname,
                    phone_number: phone_number,
                    email: email,
                    street: street,
                    number: number,
                    town: town,
                    postcode: postcode,
                    country: country
                }).then(function (response) {
                    console.log(response);
                }).catch(function (error) {
                    console.log(error);
                });
            }
        </script>
    </div>
</div>

    @endsection

