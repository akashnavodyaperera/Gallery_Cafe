
//Menu tab change
function openMenu(evt, menuName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tablink");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].style.color = "";
    }
    document.getElementById(menuName).style.display = "block";
    evt.currentTarget.style.color = "#FF5733";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();


document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const name = this.getAttribute('data-name');
        const price = parseFloat(this.getAttribute('data-price')); // Convert price to a number
        const img = this.getAttribute('data-img');

        // Retrieve cart items from localStorage or initialize an empty array
        let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

        // Check if the item already exists in the cart
        const existingItemIndex = cartItems.findIndex(item => item.name === name);

        if (existingItemIndex > -1) {
            // If the item exists, update the quantity
            cartItems[existingItemIndex].quantity += 1;
        } else {
            // If the item does not exist, add it to the cart
            cartItems.push({ name, price, img, quantity: 1 });
        }

        // Save updated cart items to localStorage
        localStorage.setItem('cartItems', JSON.stringify(cartItems));

    });
});






