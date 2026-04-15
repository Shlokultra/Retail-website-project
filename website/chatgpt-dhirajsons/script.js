const products = [
  {name:"Aashirvaad Atta", category:"Groceries", price:320},
  {name:"Rice Bag", category:"Groceries", price:500},
  {name:"Men T-Shirt", category:"Fashion", price:499},
  {name:"Mixer Grinder", category:"Home", price:2500}
];

function displayProducts(list) {
  const container = document.getElementById("product-list");
  container.innerHTML = "";

  list.forEach(p => {
    container.innerHTML += `
      <div class="card">
        <h3>${p.name}</h3>
        <p>₹${p.price}</p>
      </div>
    `;
  });
}

function filterProducts(category) {
  if(category === "all") {
    displayProducts(products);
  } else {
    displayProducts(products.filter(p => p.category === category));
  }
}

function scrollToProducts() {
  document.getElementById("products").scrollIntoView({behavior:"smooth"});
}

displayProducts(products);