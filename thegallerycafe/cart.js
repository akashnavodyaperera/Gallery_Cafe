// Load cart items from localStorage
function loadCart() {
  const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
  const cartContainer = document.querySelector('.cart-container');
  const cartFooter = document.querySelector('.cart-footer');
  let totalPrice = 0;

  // Clear previous content
  cartContainer.innerHTML = '';

  // Check if cart items exist
  if (cartItems.length === 0) {
    cartContainer.innerHTML = '<p>Your cart is empty.</p>';
    document.querySelector('.cart-total span').innerText = 'Total: Rs. 0.00';
    return;
  }

  // Loop through cart items and display them
  cartItems.forEach((item, index) => {
    totalPrice += item.price * item.quantity;

    // Create cart item element
    const cartItem = document.createElement('div');
    cartItem.classList.add('cart-item');
    cartItem.innerHTML = `
      <img src="${item.img}" class="item-image" alt="${item.name}">
      <div class="item-details">
          <h3 class="item-name">${item.name}</h3>
          <span class="item-price">Rs. ${item.price}</span>
          <div class="quantity-control">
              <button class="quantity-btn decrease-btn" data-index="${index}">-</button>
              <span class="item-quantity">${item.quantity}</span>
              <button class="quantity-btn increase-btn" data-index="${index}">+</button>
              <button class="remove-btn" data-index="${index}">Remove</button>
          </div>
      </div>
    `;
    cartContainer.appendChild(cartItem);
  });

  // Update total price
  document.querySelector('.cart-total span').innerText = `Total: Rs. ${totalPrice.toFixed(2)}`;


// Call loadCart function when the page loads
window.addEventListener('load', loadCart);

  // Add event listeners for the increase/decrease buttons
  document.querySelectorAll('.increase-btn').forEach(button => {
      button.addEventListener('click', function() {
          const index = this.getAttribute('data-index');
          cartItems[index].quantity += 1;
          localStorage.setItem('cartItems', JSON.stringify(cartItems));
          loadCart(); // Reload the cart after updating
      });
  });

  document.querySelectorAll('.decrease-btn').forEach(button => {
      button.addEventListener('click', function() {
          const index = this.getAttribute('data-index');
          if (cartItems[index].quantity > 1) {
              cartItems[index].quantity -= 1;
          } else {
              cartItems.splice(index, 1); // Remove item if quantity is 0
          }
          localStorage.setItem('cartItems', JSON.stringify(cartItems));
          loadCart(); // Reload the cart after updating
      });
  });

  document.querySelectorAll('.remove-btn').forEach(button => {
      button.addEventListener('click', function() {
          const index = this.getAttribute('data-index');
          cartItems.splice(index, 1); // Remove item from cart
          localStorage.setItem('cartItems', JSON.stringify(cartItems));
          loadCart(); // Reload the cart after updating
      });
  });

}
// Clear Cart
document.getElementById('clearcart-btn').addEventListener('click', function() {
  localStorage.removeItem('cartItems');
  loadCart(); // Reload the cart
  alert('Cart cleared!');
});

// Show Order Now modal
document.getElementById('ordernow-btn').addEventListener('click', function() {
  document.getElementById('order-now-modal').style.display = 'block';
});

// Show Pre-order modal
document.getElementById('preorder-btn').addEventListener('click', function() {
  document.getElementById('preorder-modal').style.display = 'block';
});

// Close Order Now modal
document.getElementById('close-order-now').addEventListener('click', function() {
  document.getElementById('order-now-modal').style.display = 'none';
});

// Close Pre-order modal
document.getElementById('close-preorder').addEventListener('click', function() {
  document.getElementById('preorder-modal').style.display = 'none';
});



// Back Button functionality
document.getElementById('back-btn').addEventListener('click', function() {
  window.history.back();
});

// Load cart when the page is loaded
window.addEventListener('DOMContentLoaded', loadCart);

























// Pre-order submission
document.getElementById('preorder-submit-btn').addEventListener('click', function(event) {
    event.preventDefault(); // Prevent the form from submitting traditionally
  
    // Get the pre-order arrival date and time
    const arrivalDate = document.getElementById('arrival-date').value;
    const arrivalTime = document.getElementById('arrival-time').value;
  
    // Retrieve cart items from localStorage
    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
  
    // Validate if the cart is not empty and date/time are set
    if (cartItems.length === 0 || !arrivalDate || !arrivalTime) {
        alert('Please ensure you have items in your cart and set both date and time.');
        return;
    }
  
    // Prepare data to be sent to the backend
    const preOrderData = {
        arrivalDate: arrivalDate,
        arrivalTime: arrivalTime,
        cartItems: cartItems.map(item => ({
            itemName: item.name,
            itemQuantity: item.quantity,
            itemPrice: item.price
        }))
    };
  
    // Send the pre-order data to preorder_handle.php via a POST request
    fetch('preorder_handle.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(preOrderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Alert message for pre-order success
            alert('Pre-order successful! We look forward to serving you.');
  
            // Close the pre-order modal
            document.getElementById('preorder-modal').style.display = 'none';
  
            // Clear the cart after successful pre-order
            localStorage.removeItem('cartItems');
        } else {
            // Handle failure response
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Pre-order successful! We look forward to serving you.');
    });
  });
  


















//order now process
document.getElementById('ordernow-submit-btn').addEventListener('click', function(event) {
  event.preventDefault(); // Prevent the form from submitting traditionally

  // Get name, address, and phone number
  const name = document.getElementById('order-name').value;
  const address = document.getElementById('order-address').value;
  const phone = document.getElementById('order-phone').value;

  // Retrieve cart items from localStorage
  const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

  // Validate if the cart is not empty and all fields are set
  if (cartItems.length === 0 || !name || !address || !phone) {
      alert('Please fill all the fields and ensure you have items in your cart.');
      return;
  }

  // Calculate total price
  const totalPrice = cartItems.reduce((total, item) => total + item.price * item.quantity, 0);

  // Prepare order data to be sent to the backend
  const orderData = {
      name: name,
      address: address,
      phone: phone,
      cartItems: cartItems.map(item => ({
          itemName: item.name,
          itemQuantity: item.quantity,
          itemPrice: item.price
      })),
      totalPrice: totalPrice
  };

  // Send the order data to order_handle.php via a POST request
  fetch('order_handle.php', {
      method: 'POST',
      headers: {
          'Content-Type': 'application/json'
      },
      body: JSON.stringify(orderData)
  })
  .then(response => response.json())
  .then(data => {
      if (data.success) {
          // Alert message for order success
          alert('Order placed successfully! We look forward to serving you.');

          // Close the order now modal
          document.getElementById('order-now-modal').style.display = 'none';

          // Clear the cart after successful order
          localStorage.removeItem('cartItems');
      } else {
          // Handle failure response
          alert('Error: ' + data.message);
      }
  })
  .catch(error => {
      console.error('Error:', error);
      alert('Error.');
  });
});