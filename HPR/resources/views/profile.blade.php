@extends('layout')
@section('content')

<x-header />

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<div class="m-4 cart-holder">
    <div class="d-flex flex-column cart-kosik col-xs-12 col-lg-9">
        <h4 class="fw-bold text-uppercase">Kontaktné údaje</h2>
        <div class="input-group">
            <input type="text" name="fname" id="fname" class="form-control" placeholder="Meno" value="{{$user?->name ? $user->name : ''}}"/>
            <input type="text" name="lname" id="lname" class="form-control" placeholder="Priezvisko" value="{{$user?->lastname ? $user->lastname : ''}}"/>
        </div>
        <div class="input-group">
            <input type="number" name="tel" id="tel" class="form-control" placeholder="Tel. číslo" value="{{$user?->phone_number ? $user->phone_number : ''}}" />
            <input type="email" name="email" id="email" class="form-control" placeholder= "Email" value="{{$user?->email ? $user->email : ''}}" />
        </div>
        <h4 class="fw-bold text-uppercase mt-3">Dodacie údaje</h2>
        <div class="input-group">
            <input type="text" name="street" id="street" class="form-control" placeholder="Ulica" value="{{$address?->street ? $address->street : ''}}"/>
            <input type="text" name="number" id="number" class="form-control" placeholder="Číslo" value="{{$address?->number ? $address->number : ''}}"/>
        </div>
        <div class="input-group">
            <input type="text" name="city" id="city" class="form-control" placeholder="Mesto" value="{{$address?->town ? $address->town : ''}}"/>
            <input type="number" name="psc" id="psc" class="form-control" placeholder="PSČ" value="{{$address?->postcode ? $address->postcode : ''}}"/>
        </div>
            <input type="text" name="country" id="country" class="form-control" placeholder="Krajina" value="{{$address?->country ? $address->country : ''}}"/>
        </div>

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

