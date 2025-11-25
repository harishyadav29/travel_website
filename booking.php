<?php
session_start();

$destinations = [
    'paris' => ['name' => 'Paris, France', 'price' => 1299],
    'bali' => ['name' => 'Bali, Indonesia', 'price' => 899],
    'tokyo' => ['name' => 'Tokyo, Japan', 'price' => 1499],
    'santorini' => ['name' => 'Santorini, Greece', 'price' => 1099],
    'dubai' => ['name' => 'Dubai, UAE', 'price' => 1199],
    'maldives' => ['name' => 'Maldives', 'price' => 1799],
    'rome' => ['name' => 'Rome, Italy', 'price' => 1149],
    'new-york' => ['name' => 'New York, USA', 'price' => 1399]
];

$dest_id = isset($_GET['dest']) ? $_GET['dest'] : 'paris';
$destination = isset($destinations[$dest_id]) ? $destinations[$dest_id] : $destinations['paris'];

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $travelers = intval($_POST['travelers'] ?? 1);
    $travel_date = $_POST['travel_date'] ?? '';
    $special_requests = trim($_POST['special_requests'] ?? '');
    
    if (empty($name) || empty($email) || empty($phone) || empty($travel_date)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Initialize bookings array if not exists
        if (!isset($_SESSION['bookings'])) {
            $_SESSION['bookings'] = [];
        }
        
        // Create booking
        $booking = [
            'id' => uniqid('BKG'),
            'destination' => $destination['name'],
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'travelers' => $travelers,
            'travel_date' => $travel_date,
            'special_requests' => $special_requests,
            'total_price' => $destination['price'] * $travelers,
            'booking_date' => date('Y-m-d H:i:s')
        ];
        
        $_SESSION['bookings'][] = $booking;
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo $destination['name']; ?> - Wanderlust Travels</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <i class="fas fa-plane-departure"></i>
                <span>Wanderlust</span>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="destinations.php">Destinations</a></li>
                <li><a href="bookings.php">My Bookings</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Booking Section -->
    <section class="booking-section">
        <div class="container">
            <h2 class="section-title">Book Your Trip to <?php echo $destination['name']; ?></h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Booking Successful!</strong> Your trip has been booked. 
                    <a href="bookings.php">View your bookings</a>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <strong>Error:</strong> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form class="booking-form" method="POST" id="bookingForm">
                <div class="form-group">
                    <label for="name"><i class="fas fa-user"></i> Full Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone"><i class="fas fa-phone"></i> Phone Number *</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                
                <div class="form-group">
                    <label for="travelers"><i class="fas fa-users"></i> Number of Travelers *</label>
                    <input type="number" id="travelers" name="travelers" min="1" max="10" value="1" required>
                </div>
                
                <div class="form-group">
                    <label for="travel_date"><i class="fas fa-calendar"></i> Travel Date *</label>
                    <input type="date" id="travel_date" name="travel_date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="special_requests"><i class="fas fa-comment"></i> Special Requests</label>
                    <textarea id="special_requests" name="special_requests" rows="4" placeholder="Any special requirements or preferences..."></textarea>
                </div>
                
                <div class="form-group">
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 5px;">
                        <strong>Price per person:</strong> $<?php echo number_format($destination['price']); ?><br>
                        <strong>Total Price:</strong> <span id="totalPrice">$<?php echo number_format($destination['price']); ?></span>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-check"></i> Confirm Booking
                </button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Wanderlust</h3>
                    <p>Your trusted travel partner for unforgettable adventures around the globe.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="destinations.php">Destinations</a></li>
                        <li><a href="bookings.php">My Bookings</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Wanderlust Travels. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        const pricePerPerson = <?php echo $destination['price']; ?>;
        const travelersInput = document.getElementById('travelers');
        const totalPriceSpan = document.getElementById('totalPrice');
        
        travelersInput.addEventListener('input', function() {
            const travelers = parseInt(this.value) || 1;
            const total = pricePerPerson * travelers;
            totalPriceSpan.textContent = '$' + total.toLocaleString();
        });
    </script>
    <script src="script.js"></script>
</body>
</html>