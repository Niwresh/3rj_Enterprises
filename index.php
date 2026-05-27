<?php
// Landing page - No session needed for customers
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3RJ's Auto Trading - Premium Auto Parts & Trading</title>
    <link rel="stylesheet" href="./assests/css/index.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <h1>3RJ's <span>Auto Trading</span></h1>
        </div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#products">Products</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="login.php" class="login-btn-nav"><i class="fas fa-lock"></i> Staff Login</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Welcome to 3RJ's Auto Trading</h1>
            <p>Your Trusted Partner for Quality Auto Parts & Trading Solutions</p>
            <a href="#products" class="cta-button">Shop Now</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-oil-can"></i>
                <h3>Premium Engine Oil</h3>
                <p>High-quality engine oils for all vehicle types</p>
            </div>
            <div class="service-card">
                <i class="fas fa-tachometer-alt"></i>
                <h3>Performance Parts</h3>
                <p>Upgrade your ride with performance components</p>
            </div>
            <div class="service-card">
                <i class="fas fa-tools"></i>
                <h3>Auto Repair Services</h3>
                <p>Professional repair and maintenance</p>
            </div>
            <div class="service-card">
                <i class="fas fa-truck"></i>
                <h3>Bulk Trading</h3>
                <p>Wholesale auto parts for businesses</p>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <h2 class="section-title">Our Best Products</h2>
        <div class="products-grid">
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-oil-can"></i>
                </div>
                <div class="product-info">
                    <h3>Synthetic Engine Oil</h3>
                    <p>5W-30 Full Synthetic, 5 Liters</p>
                    <div class="product-price">₱2,500</div>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-car"></i>
                </div>
                <div class="product-info">
                    <h3>Brake Pads</h3>
                    <p>Ceramic Disc Brake Pads</p>
                    <div class="product-price">₱1,200</div>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-air-freshener"></i>
                </div>
                <div class="product-info">
                    <h3>Air Filter</h3>
                    <p>High Flow Air Filter</p>
                    <div class="product-price">₱450</div>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-plug"></i>
                </div>
                <div class="product-info">
                    <h3>Spark Plugs</h3>
                    <p>Iridium Spark Plugs (Set of 4)</p>
                    <div class="product-price">₱600</div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="about-content">
            <div class="about-text">
                <h2>About 3RJ's Auto Trading</h2>
                <p>Since 2020, 3RJ's Auto Trading has been providing premium auto parts and exceptional service to car enthusiasts and professional mechanics across the region.</p>
                <p>We pride ourselves on quality products, competitive pricing, and outstanding customer service. Our team of experts ensures you get the right parts for your vehicle.</p>
            </div>
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">5000+</div>
                    <p>Happy Customers</p>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <p>Products Sold</p>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <p>Partner Shops</p>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4.9</div>
                    <p>Customer Rating</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <h2 class="section-title">Contact Us</h2>
        <div class="contact-container">
            <div class="contact-info">
                <h3>Get In Touch</h3>
                <div class="contact-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>123 Auto Row, Manila, Philippines</span>
                </div>
                <div class="contact-detail">
                    <i class="fas fa-phone"></i>
                    <span>+63 912 345 6789</span>
                </div>
                <div class="contact-detail">
                    <i class="fas fa-envelope"></i>
                    <span>info@3rjsautotrading.com</span>
                </div>
                <div class="contact-detail">
                    <i class="fas fa-clock"></i>
                    <span>Mon-Sat: 8:00 AM - 6:00 PM</span>
                </div>
            </div>
            <div class="contact-form">
                <form action="#" method="POST">
                    <input type="text" placeholder="Your Name" required>
                    <input type="email" placeholder="Your Email" required>
                    <input type="text" placeholder="Subject">
                    <textarea rows="5" placeholder="Your Message"></textarea>
                    <button type="submit">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
        <p>&copy; 2024 3RJ's Auto Trading. All rights reserved.</p>
        <p style="margin-top: 10px; font-size: 14px;">Quality Auto Parts | Professional Service | Trusted Trading</p>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(0, 0, 0, 0.98)';
            } else {
                navbar.style.background = 'rgba(0, 0, 0, 0.95)';
            }
        });
    </script>
</body>
</html>