<x-guest-layout>
    <x-auth-card>
        <!-- Validation Errors -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <div class="d-flex flex-column">

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <h4 class="fw-bold">Registrácia</h4>


            
            <!-- Name -->
            <!-- <div>
                <x-label for="name" :value="__('Name')" />

                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
            </div> -->

            <!-- Email Address -->
            <div class="mt-4">
                <input id="email" class="p-1 rounded border border-dark" type="email" name="email" style="font-family: FontAwesome, montserrat" placeholder='&#xf0e0 emailová adresa' required />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <input id="password" class="mt-1 p-1 rounded border border-dark" type="password" name="password" style="font-family: FontAwesome, montserrat" placeholder='&#xf023  heslo' required autocomplete="new-password" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <input id="password_confirmation" class="mt-1 p-1 rounded border border-dark" type="password" name="password_confirmation" style="font-family: FontAwesome, montserrat" placeholder='&#xf023  potvrdenie hesla' required />
            </div>

                <button class="d-flex mt-1 text-uppercase fw-bold btn btn-dark justify-content-between w-100 mt-4" type="submit">
                Registrovať
                <img src="./images/icons/chevron-right-figma.svg" alt="arrow right" class="img-fluid" />
                </button>

                <small class="d-flex justify-content-center mt-4 text-center">
                  
                  Už máte účet?&nbsp;
                  <a class="link-dark" href="{{ route('login') }}">Prihláste sa</a>
                </small>
            </div>
        </form>
        </div>
    </x-auth-card>
</x-guest-layout>
