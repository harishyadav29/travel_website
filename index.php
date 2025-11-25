<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanderlust Travels - Explore the World</title>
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="destinations.php">Destinations</a></li>
                <li><a href="bookings.php">My Bookings</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Discover Your Next Adventure</h1>
            <p>Explore amazing destinations around the world</p>
            <a href="destinations.php" class="btn btn-primary">Explore Now</a>
        </div>
    </section>

    <!-- Featured Destinations -->
    <section class="featured">
        <div class="container">
            <h2 class="section-title">Popular Destinations</h2>
            <div class="destinations-grid">
                <div class="destination-card">
                    <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800" alt="Paris">
                    <div class="card-content">
                        <h3>Paris, France</h3>
                        <p>City of Lights and Romance</p>
                        <div class="card-footer">
                            <span class="price">From $1,299</span>
                            <a href="booking.php?dest=paris" class="btn btn-small">Book Now</a>
                        </div>
                    </div>
                </div>

                <div class="destination-card">
                    <img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?w=800" alt="Bali">
                    <div class="card-content">
                        <h3>Bali, Indonesia</h3>
                        <p>Tropical Paradise</p>
                        <div class="card-footer">
                            <span class="price">From $899</span>
                            <a href="booking.php?dest=bali" class="btn btn-small">Book Now</a>
                        </div>
                    </div>
                </div>

                <div class="destination-card">
                    <img src="https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800" alt="Tokyo">
                    <div class="card-content">
                        <h3>Tokyo, Japan</h3>
                        <p>Modern Meets Traditional</p>
                        <div class="card-footer">
                            <span class="price">From $1,499</span>
                            <a href="booking.php?dest=tokyo" class="btn btn-small">Book Now</a>
                        </div>
                    </div>
                </div>

                <div class="destination-card">
                    <img src="https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?w=800" alt="Santorini">
                    <div class="card-content">
                        <h3>Santorini, Greece</h3>
                        <p>White-Washed Beauty</p>
                        <div class="card-footer">
                            <span class="price">From $1,099</span>
                            <a href="booking.php?dest=santorini" class="btn btn-small">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Why Choose Us</h2>
            <div class="features-grid">
                <div class="feature-box">
                    <i class="fas fa-dollar-sign"></i>
                    <h3>Best Prices</h3>
                    <p>Competitive rates guaranteed</p>
                </div>
                <div class="feature-box">
                    <i class="fas fa-headset"></i>
                    <h3>24/7 Support</h3>
                    <p>Always here to help you</p>
                </div>
                <div class="feature-box">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Secure Booking</h3>
                    <p>Your data is protected</p>
                </div>
                <div class="feature-box">
                    <i class="fas fa-globe"></i>
                    <h3>Worldwide Coverage</h3>
                    <p>200+ destinations</p>
                </div>
            </div>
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