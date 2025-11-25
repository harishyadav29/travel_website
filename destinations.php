<?php
session_start();

$destinations = [
    [
        'id' => 'paris',
        'name' => 'Paris, France',
        'description' => 'Experience the romance of the City of Lights with iconic landmarks like the Eiffel Tower and Louvre Museum.',
        'price' => 1299,
        'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800',
        'duration' => '7 days'
    ],
    [
        'id' => 'bali',
        'name' => 'Bali, Indonesia',
        'description' => 'Discover tropical paradise with stunning beaches, ancient temples, and lush rice terraces.',
        'price' => 899,
        'image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?w=800',
        'duration' => '10 days'
    ],
    [
        'id' => 'tokyo',
        'name' => 'Tokyo, Japan',
        'description' => 'Immerse yourself in a unique blend of ultramodern and traditional culture.',
        'price' => 1499,
        'image' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800',
        'duration' => '8 days'
    ],
    [
        'id' => 'santorini',
        'name' => 'Santorini, Greece',
        'description' => 'Enjoy breathtaking sunsets and white-washed buildings overlooking the Aegean Sea.',
        'price' => 1099,
        'image' => 'https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?w=800',
        'duration' => '6 days'
    ],
    [
        'id' => 'dubai',
        'name' => 'Dubai, UAE',
        'description' => 'Experience luxury and innovation in the land of skyscrapers and golden deserts.',
        'price' => 1199,
        'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800',
        'duration' => '5 days'
    ],
    [
        'id' => 'maldives',
        'name' => 'Maldives',
        'description' => 'Escape to pristine beaches and crystal-clear waters in this tropical island paradise.',
        'price' => 1799,
        'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800',
        'duration' => '7 days'
    ],
    [
        'id' => 'rome',
        'name' => 'Rome, Italy',
        'description' => 'Step back in time exploring ancient ruins, magnificent art, and world-famous cuisine.',
        'price' => 1149,
        'image' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800',
        'duration' => '6 days'
    ],
    [
        'id' => 'new-york',
        'name' => 'New York, USA',
        'description' => 'Discover the city that never sleeps with iconic landmarks and diverse culture.',
        'price' => 1399,
        'image' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800',
        'duration' => '7 days'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations - Wanderlust Travels</title>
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
                <li><a href="destinations.php" class="active">Destinations</a></li>
                <li><a href="bookings.php">My Bookings</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Destinations Section -->
    <section class="featured">
        <div class="container">
            <h2 class="section-title">All Destinations</h2>
            <div class="destinations-grid">
                <?php foreach ($destinations as $dest): ?>
                <div class="destination-card">
                    <img src="<?php echo $dest['image']; ?>" alt="<?php echo $dest['name']; ?>">
                    <div class="card-content">
                        <h3><?php echo $dest['name']; ?></h3>
                        <p><?php echo $dest['description']; ?></p>
                        <div style="margin: 1rem 0;">
                            <i class="fas fa-clock"></i> <?php echo $dest['duration']; ?>
                        </div>
                        <div class="card-footer">
                            <span class="price">From $<?php echo number_format($dest['price']); ?></span>
                            <a href="booking.php?dest=<?php echo $dest['id']; ?>" class="btn btn-primary btn-small">Book Now</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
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