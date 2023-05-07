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
    cartObj.push(item);
    localStorage.setItem("cart", JSON.stringify(cartObj));
}

function removeFromLocalCart() {
    localStorage.removeItem("cart");
}
