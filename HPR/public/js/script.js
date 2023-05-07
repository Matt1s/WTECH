function generateToken() {
    var chars =
        "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    var token = "";
    for (var i = 0; i < 16; i++) {
        token += chars[Math.floor(Math.random() * chars.length)];
    }
    return token;
}

function isLogged() {
    if (localStorage.getItem("token") == null) {
        //random hexadecimal token
        var token = generateToken();

        localStorage.setItem("token", token);
    } else {
        var token = localStorage.getItem("token");
    }
}

function addToLocalCart(item) {
    if (localStorage.getItem("cart") == null) {
        localStorage.setItem("cart", JSON.stringify([]));
    }

    const cart = localStorage.getItem("cart");
    const cartObj = JSON.parse(cart);
    console.log("CART ", cartObj);
    console.log("CART item: ", item);

    for (let i = 0; i < cartObj.length; i++) {
        if (cartObj[i][1].id == item[1].id) {
            cartObj[i][3] = parseInt(cartObj[i][3]) + parseInt(item[3]);
            // console.log("CART parseint", parseInt(cartObj[i][3]));
            // console.log("CART item parseint", parseInt(item[3]));
            // console.log(parseInt(cartObj[i][3]) + parseInt(item[3]));
            localStorage.setItem("cart", JSON.stringify(cartObj));
            return;
        }
    }

    cartObj.push(item);
    localStorage.setItem("cart", JSON.stringify(cartObj));
}

function removeFromLocalCart() {
    localStorage.removeItem("cart");
}

function removeLocalProduct(id) {
    const cart = localStorage.getItem("cart");
    const cartObj = JSON.parse(cart);
    console.log("CART ", id);
    console.log(cartObj);

    for (let i = 0; i < cartObj.length; i++) {
        if (cartObj[i][1].id == id) {
            cartObj.splice(i, 1);
        }
    }

    localStorage.setItem("cart", JSON.stringify(cartObj));
}

function updateLocalProduct(productId, quantity) {
    const cart = localStorage.getItem("cart");
    const cartObj = JSON.parse(cart);

    for (let i = 0; i < cartObj.length; i++) {
        if (cartObj[i][1].id == productId) {
            cartObj[i][3] = quantity;
        }
    }

    console.log(cartObj);

    localStorage.setItem("cart", JSON.stringify(cartObj));
}

function createLocalCart() {
    if (localStorage.getItem("cart") == null) {
        localStorage.setItem("cart", JSON.stringify([]));
    }
}
