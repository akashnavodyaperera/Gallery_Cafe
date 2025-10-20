<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Customers</title>
    <link rel="stylesheet" href="style/adminpanel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />

    
</head>
<body>

    <!-- Header Start -->
    <header class="header">
        <div class="logo-container">
            <a href="home.html" class="logo-text">The Gallery Cafe</a>
        </div>
        <nav class="navbar">
            <ul>
                <li>Welcome Admin</li>
            </ul>
        </nav>              
        <div class="header-buttons">
            <a class="ord" href="logout.php">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> Log Out
                </button>
            </a>
        </div>
    </header>
    <!-- Header End -->
    
    <h1>Car Parking Availability</h1>

    <!-- Parking availability indicator -->
    <p>Available parking spaces: <span id="available-spaces">20</span> / 20</p>

    <div class="parking-lot">
    <!-- Create 20 parking slots with data attributes -->
    <div class="parking-slot" data-slot-number="1" id="slot-1"></div>
    <div class="parking-slot" data-slot-number="2" id="slot-2"></div>
    <div class="parking-slot" data-slot-number="3" id="slot-3"></div>
    <div class="parking-slot" data-slot-number="4" id="slot-4"></div>
    <div class="parking-slot" data-slot-number="5" id="slot-5"></div>
    <div class="parking-slot" data-slot-number="6" id="slot-6"></div>
    <div class="parking-slot" data-slot-number="7" id="slot-7"></div>
    <div class="parking-slot" data-slot-number="8" id="slot-8"></div>
    <div class="parking-slot" data-slot-number="9" id="slot-9"></div>
    <div class="parking-slot" data-slot-number="10" id="slot-10"></div>
    <div class="parking-slot" data-slot-number="11" id="slot-11"></div>
    <div class="parking-slot" data-slot-number="12" id="slot-12"></div>
    <div class="parking-slot" data-slot-number="13" id="slot-13"></div>
    <div class="parking-slot" data-slot-number="14" id="slot-14"></div>
    <div class="parking-slot" data-slot-number="15" id="slot-15"></div>
    <div class="parking-slot" data-slot-number="16" id="slot-16"></div>
    <div class="parking-slot" data-slot-number="17" id="slot-17"></div>
    <div class="parking-slot" data-slot-number="18" id="slot-18"></div>
    <div class="parking-slot" data-slot-number="19" id="slot-19"></div>
    <div class="parking-slot" data-slot-number="20" id="slot-20"></div>
</div>

<script>
  // Get all the parking slots and the available spaces indicator
  const parkingSlots = document.querySelectorAll('.parking-slot');
  const availableSpacesIndicator = document.getElementById('available-spaces');

  // Set the total number of parking spaces
  let totalSpaces = 20;
  let availableSpaces = totalSpaces;

  // Function to handle booking/unbooking
  function toggleSlot(event) {
    const slot = event.target;
    const slotNumber = slot.getAttribute('data-slot-number');

    // AJAX request to update booking status in the database
    fetch('park_handle.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ slotNumber: slotNumber }),
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Update the slot display based on the booking status
        if (data.isBooked) {
          slot.classList.add('booked');
          slot.textContent = 'Booked';  // Show 'Booked' when the slot is booked
          availableSpaces--;
        } else {
          slot.classList.remove('booked');
          slot.textContent = ''; // Clear the text when unbooked
          availableSpaces++;
        }

        // Update the available parking spaces indicator
        availableSpacesIndicator.textContent = availableSpaces;
      } else {
        console.error('Error updating booking status:', data.message);
      }
    })
    .catch(error => console.error('Error:', error));
  }

  // Function to load initial slot statuses
  function loadInitialSlots() {
    fetch('park_handle.php')
      .then(response => response.json())
      .then(slots => {
        slots.forEach(slot => {
          const parkingSlot = document.getElementById(`slot-${slot.slot_number}`);
          if (slot.is_booked) {
            parkingSlot.classList.add('booked');
            parkingSlot.textContent = 'Booked'; // Display 'Booked' for booked slots
            availableSpaces--;
          }
        });
        availableSpacesIndicator.textContent = availableSpaces;
      })
      .catch(error => console.error('Error loading initial slots:', error));
  }

  // Attach event listener to each parking slot
  parkingSlots.forEach(slot => {
    slot.addEventListener('click', toggleSlot);
  });

  // Load initial slots on page load
  loadInitialSlots();
</script>
</body>
</html>
