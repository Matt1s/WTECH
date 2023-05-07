@extends('layout')
@section('content')

    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <x-header/>

    <div class="m-4 cart-holder">
      <!-- KOSIK -->
      <div class="d-flex flex-column cart-kosik col-xs-12 col-lg-9">
        <h2 class="fw-bold text-uppercase">Košík</h2>

        <!-- produkt v kosiku -->
        <div class="grid-6 cart-product">

          @for ($i = 0; $i < count($ordered_products_info); $i++)

          <img
            src="{{asset($ordered_products_details[$i]->gallery->image_path[0])}}"
            alt="Produkt"
            class="cart-image"
          />
          <div>
            <h6>Názov produktu</h6>
            <p class="text-uppercase cart-product-name">
              {{$ordered_products_details[$i]->name}}
            </p>
          </div>

          <div>
            <h6>Veľkost</h6>
            <p class="cart-product-other">
             {{$products[$i]->size}}
            </p>
          </div>

          <div>
            <h6>Cena</h6>
            <p class="cart-product-other">
             {{$products[$i]->price}}€
            </p>
          </div>

          <div class="quantity-picker">
            <h6>Množstvo</h6>
            <div class="input-group mb-3">
              <button
                class="btn btn-outline-secondary"
                type="button"
                id="quantity-minus"
              >
                -
              </button>
              <input
                type="number"
                class="form-control text-center"
                value="{{$ordered_products_info[$i]->quantity}}"
                id="quantity-input"
              />
              <button
                class="btn btn-outline-secondary"
                type="button"
                id="quantity-plus"
              >
                +
              </button>
            </div>
          </div>

          <ion-icon name="close-outline" class="cart-delete-icon"></ion-icon>
         @endfor
        </div>
        
      </div>

      <!-- SUMAR OBJEDNAVOK -->
      <div class="col-xs-12 col-lg-3 cart-summary-holder">
        <h2 class="fw-bold text-uppercase">Sumár objednávky</h2>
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
            <p>

              {{$dph}}€

            </p>
          </div>
          <hr />
          <div class="d-flex justify-content-between cart-total">
            <p class="fw-bold">SPOLU</p>
            <p class="fw-bold">{{$total_price}}€</p>
          </div>
          <hr />
        </div>
        <button
          class="d-flex text-uppercase btn btn-dark justify-content-between align-items-center cart-summary-button"
          type="submit"
          id = "checkout"
     
        >
          kontaktné údaje
          <img
            src="./images/icons/chevron-right-figma.svg"
            alt="arrow right"
            class="img-fluid"
          />
        </button>
      </div>
    </div>

  



<script>
  document.querySelectorAll(".quantity-picker button").forEach((item) => {
    item.addEventListener("click", (event) => {
      // get value of quantity input
      let quantity = document.querySelectorAll("#quantity-input");
      let minusButtons = document.querySelectorAll("#quantity-minus");
      let plusButtons = document.querySelectorAll("#quantity-plus");

      // incrase or decrease value of quantity input by 1 based on button clicked
      if (event.target === minusButtons[0] && quantity[0].value > 1) {
        quantity[0].value = parseInt(quantity[0].value) - 1;
      } else if (event.target === plusButtons[0]) {
        quantity[0].value = parseInt(quantity[0].value) + 1;
      } else if (event.target === minusButtons[1] && quantity[1].value > 1) {
        quantity[1].value = parseInt(quantity[1].value) - 1;
      } else if (event.target === plusButtons[1]) {
        quantity[1].value = parseInt(quantity[1].value) + 1;
      } else if (event.target === minusButtons[2] && quantity[2].value > 1) {
        quantity[2].value = parseInt(quantity[2].value) - 1;
      } else if (event.target === plusButtons[2]) {
        quantity[2].value = parseInt(quantity[2].value) + 1;
      }
    });
  });


  document.getElementById("checkout").addEventListener("click", checkout);


  function checkout(){
    const logged = <?php echo json_encode(auth()->check()); ?>;
    console.log(logged);

    if(logged){
      window.location.href = '{{ route('checkout') }}';
      return;
    }
    
    const cart = JSON.parse(localStorage.getItem('cart'));

         
    axios.post('/cart/guest',
    {
        cart: cart
    }
    ).then(function (response) {

      var queryString = '?data=' + JSON.stringify(response.data);
        window.location.href = '/checkout' + queryString;
    }).catch(function (error) {
        console.log(error);
        alert("Something went wrong")
    }); 


    
  }


</script>

@endsection
