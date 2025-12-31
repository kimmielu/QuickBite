let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(name, price){
 let existing = cart.find(item => item.name === name);

 if(existing){
   existing.qty++;
 } else {
   cart.push({name, price, qty:1});
 }

 localStorage.setItem("cart", JSON.stringify(cart));
 alert("Added to cart!");
}
