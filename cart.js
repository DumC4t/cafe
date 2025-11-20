// Shopping cart management
const cart = JSON.parse(localStorage.getItem("cart")) || []

function updateCartCount() {
  const count = cart.reduce((sum, item) => sum + item.quantity, 0)
  const cartCountEl = document.getElementById("cart-count")
  if (cartCountEl) {
    cartCountEl.textContent = count
  }
}

function addToCart(itemId, itemName, itemPrice) {
  const existingItem = cart.find((item) => item.id === itemId)

  if (existingItem) {
    existingItem.quantity += 1
  } else {
    cart.push({
      id: itemId,
      name: itemName,
      price: Number.parseFloat(itemPrice),
      quantity: 1,
    })
  }

  localStorage.setItem("cart", JSON.stringify(cart))
  updateCartCount()
  alert(itemName + " added to cart!")
}

// Event listeners for add to cart buttons
document.querySelectorAll(".add-to-cart").forEach((button) => {
  button.addEventListener("click", function () {
    const itemId = Number.parseInt(this.dataset.itemId)
    const itemName = this.dataset.itemName
    const itemPrice = this.dataset.itemPrice
    addToCart(itemId, itemName, itemPrice)
  })
})

// Initialize cart count on page load
updateCartCount()
