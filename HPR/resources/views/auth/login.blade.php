<x-guest-layout>
    <x-auth-card>
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="d-flex flex-column">
            <h4 class="fw-bold">Prihlásenie</h4>

            <!-- Email Address -->
            <div>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                <input id="email" class="p-1 rounded border border-dark" style="font-family: FontAwesome, montserrat" placeholder='&#xf0e0 emailová adresa' type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <input id="password" class="mt-1 p-1 rounded border border-dark" style="font-family: FontAwesome, montserrat" 
                placeholder='&#xf023  heslo' type="password" name="password" required autocomplete="current-password" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="remember">
                    <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
            <button class="d-flex mt-1 text-uppercase fw-bold btn btn-dark justify-content-between" type="submit"> Prihlásiť sa 
                <img src="./images/icons/chevron-right-figma.svg" alt="arrow right" class="img-fluid" />
                </button>

                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <small class="d-flex justify-content-center mt-2 text-center">
                  
                  Ešte nemáš účet?&nbsp;
                  <a class="link-dark" href="./register.html">Zaregistrujte sa</a>
                </small>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
