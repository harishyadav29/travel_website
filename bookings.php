<?php
session_start();

$bookings = isset($_SESSION['bookings']) ? $_SESSION['bookings'] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Wanderlust Travels</title>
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
                <li><a href="bookings.php" class="active">My Bookings</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Bookings Section -->
    <section class="bookings-list">
        <div class="container">
            <h2 class="section-title">My Bookings</h2>
            
            <?php if (empty($bookings)): ?>
                <div style="text-align: center; padding: 3rem 0;">
                    <i class="fas fa-suitcase" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                    <h3>No bookings yet</h3>
                    <p>Start planning your next adventure!</p>
                    <a href="destinations.php" class="btn btn-primary" style="margin-top: 1rem;">Browse Destinations</a>
                </div>
            <?php else: ?>
                <?php foreach (array_reverse($bookings) as $booking): ?>
                <div class="booking-item">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <h3><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($booking['destination']); ?></h3>
                            <p style="color: #666;">Booking ID: <?php echo $booking['id']; ?></p>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 1.5rem; font-weight: bold; color: #667eea;">
                                $<?php echo number_format($booking['total_price']); ?>
                            </div>
                            <small style="color: #666;">Total Price</small>
                        </div>
                    </div>
                    
                    <div class="booking-details">
                        <div class="booking-detail">
                            <i class="fas fa-user"></i>
                            <div>
                                <strong>Name:</strong><br>
                                <?php echo htmlspecialchars($booking['name']); ?>
                            </div>
                        </div>
                        
                        <div class="booking-detail">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email:</strong><br>
                                <?php echo htmlspecialchars($booking['email']); ?>
                            </div>
                        </div>
                        
                        <div class="booking-detail">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Phone:</strong><br>
                                <?php echo htmlspecialchars($booking['phone']); ?>
                            </div>
                        </div>
                        
                        <div class="booking-detail">
                            <i class="fas fa-users"></i>
                            <div>
                                <strong>Travelers:</strong><br>
                                <?php echo $booking['travelers']; ?> person(s)
                            </div>
                        </div>
                        
                        <div class="booking-detail">
                            <i class="fas fa-calendar"></i>
                            <div>
                                <strong>Travel Date:</strong><br>
                                <?php echo date('F d, Y', strtotime($booking['travel_date'])); ?>
                            </div>
                        </div>
                        
                        <div class="booking-detail">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Booked On:</strong><br>
                                <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($booking['special_requests'])): ?>
                    <div style="margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                        <strong><i class="fas fa-comment"></i> Special Requests:</strong><br>
                        <?php echo nl2br(htmlspecialchars($booking['special_requests'])); ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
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

    <script src="script.js"></script>
</body>
</html>