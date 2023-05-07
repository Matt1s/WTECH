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
                class="btn btn-outline-secondary minus-button"
                type="button"
                id="quantity-minus-{{$products[$i]->id}}"
              >
                -
              </button>
              <input
                type="number"
                class="form-control text-center"
                value="{{$ordered_products_info[$i]->quantity}}"
                id="quantity-input"
                readonly
              />
              <button
                class="btn btn-outline-secondary plus-button"
                type="button"
                id="quantity-plus-{{$products[$i]->id}}"
              >
                +
              </button>
            </div>
          </div>

          <ion-icon name="close-outline" class="cart-delete-icon" id='delete-product-{{$products[$i]->id}}'></ion-icon>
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
    item.addEventListener("click", async (event) => {

      const logged = <?php echo json_encode(auth()->check()); ?>;

      // get value of quantity input
      let quantity = document.querySelectorAll("#quantity-input");
      let minusButtons = document.querySelectorAll(".minus-button");
      let plusButtons = document.querySelectorAll(".plus-button");

      const productId = item.id.split("-")[2];
      // incrase or decrease value of quantity input by 1 based on button clicked
      for(var i = 0; i < minusButtons.length; i++) {
      
        if (event.target === minusButtons[i] && quantity[i].value > 1) {
          quantity[i].value = parseInt(quantity[i].value) - 1;
       
          
          await axios.post('/cart/update',
            {
                productId: productId,
                quantity: quantity[i].value
            }
            ).then(function (response) {
                console.log(response.data.success);
            
              if(!logged && response.data.success){
                console.log("logged out");
                updateLocalProduct(productId, quantity[i].value);
                const cart = JSON.parse(localStorage.getItem('cart'));
              axios.post('/cart/guest',
              {
                  cart: cart
            }
            ).then(function (response) {
                    console.log(response.data);
                    var queryString = '?data=' + JSON.stringify(response.data);
                      window.location.href = '/cart' + queryString;
                
            }).catch(function (error) {
                console.log(error);
                alert("Something went wrong")
            });        

            }

            window.location.reload();
            }).catch(function (error) {
                console.log(error);
                alert("Something went wrong")
            });
          


        } else if (event.target === plusButtons[i]) {
          quantity[i].value = parseInt(quantity[i].value) + 1;
         
            
         await axios.post('/cart/update',
            {
                productId: productId,
                quantity: quantity[i].value
            }
            ).then(function (response) {
                console.log(response.data.success);
            
              if(!logged && response.data.success){
                console.log("logged out");
                updateLocalProduct(productId, quantity[i].value);
                const cart = JSON.parse(localStorage.getItem('cart'));
              axios.post('/cart/guest',
              {
                  cart: cart
            }
            ).then(function (response) {
                    console.log(response.data);
                    var queryString = '?data=' + JSON.stringify(response.data);
                      window.location.href = '/cart' + queryString;
                
            }).catch(function (error) {
                console.log(error);
                alert("Something went wrong")
            });        

            }

            window.location.reload();
            }).catch(function (error) {
                console.log(error);
                alert("Something went wrong")
            });
          
  
        }
      }




    });
  });


  document.getElementById("checkout").addEventListener("click", checkout);


  function checkout(){
    const logged = <?php echo json_encode(auth()->check()); ?>;
    console.log(logged);

    if(logged){

     const number_products = <?php echo count($ordered_products_info) ?>;
      if(number_products == 0){
        alert("Cart is empty");
        return;
      }
      window.location.href = '{{ route('checkout') }}';
      return;
      
    }
    
    const cart = JSON.parse(localStorage.getItem('cart'));

    if(cart.length == 0){
      alert("Cart is empty");
      return;
    }
    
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

    // document.getElementById("delete-product").addEventListener("click", deleteProduct); 
var icons = document.querySelectorAll(".cart-delete-icon");
for (var i = 0; i < icons.length; i++) {

  icons[i].addEventListener("click", deleteProduct);
    
}


function deleteProduct(event){

    // get the ID of the product from the icon ID
    var productId = this.id.split("-")[2];
    console.log("Deleting product with ID:", productId);
    // delete the product from the cart or do other actions

    const logged = <?php echo json_encode(auth()->check()); ?>;
    console.log(logged);

    if(logged){
     
    axios.post('/cart/delete',
    {
        productId: productId
    }
    ).then(function (response) {
        console.log(response);
        window.location.reload();
    }).catch(function (error) {
        console.log(error);
        alert("Something went wrong")
       
    });
    }
    else{

      removeLocalProduct(productId);
      const cart = JSON.parse(localStorage.getItem('cart'));
      axios.post('/cart/guest',
            {
                cart: cart
            }
            ).then(function (response) {
                    console.log(response.data);
                    var queryString = '?data=' + JSON.stringify(response.data);
                      window.location.href = '/cart' + queryString;
                
            }).catch(function (error) {
                console.log(error);
                alert("Something went wrong")
            });        

     
    }
  
}



</script>

@endsection
