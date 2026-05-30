<?php
// Landing page - No session needed for customers
require_once 'config/databse.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>3RJ's Auto Trading - Premium Auto Parts & Trading</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
            overflow-x: hidden;
        }

        /* Navigation - Fixed for mobile */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.95);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo h1 {
            font-family: 'Orbitron', monospace;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #fff 0%, #ff6b6b 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .logo span {
            font-size: 0.8rem;
            display: block;
            color: #ff6b6b;
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 5px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links li a {
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }

        .nav-links li a:hover {
            color: #ff6b6b;
        }

        .login-btn-nav {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
        }

        .login-btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
            color: white !important;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=1920');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 100px 20px 50px;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            font-family: 'Orbitron', monospace;
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: #ddd;
        }

        .cta-button {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.3);
        }

        /* Section Common Styles */
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 50px;
            font-family: 'Orbitron', monospace;
            background: linear-gradient(135deg, #fff, #ff6b6b);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        section {
            padding: 80px 5%;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            transition: 0.3s;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.1);
            border-color: #ff6b6b;
        }

        .service-card i {
            font-size: 50px;
            color: #ff6b6b;
            margin-bottom: 20px;
        }

        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
        }

        /* Products Grid - FIXED: 3 items per row on ALL devices */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: #ff6b6b;
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image i {
            font-size: 80px;
            color: #ff6b6b;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-info h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .product-info p {
            color: #aaa;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 1.5rem;
            color: #ff6b6b;
            font-weight: bold;
        }

        .product-stock {
            font-size: 0.8rem;
            color: #4caf50;
            margin-top: 10px;
        }

        .product-stock.low {
            color: #ff9800;
        }

        .product-stock.out {
            color: #f44336;
        }

        /* About Section */
        .about {
            background: linear-gradient(135deg, #0a0a0a, #1a1a2e);
        }

        .about-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-text p {
            margin-bottom: 20px;
            line-height: 1.6;
            color: #ddd;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ff6b6b;
            font-family: 'Orbitron', monospace;
        }

        /* Contact Section */
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }

        .contact-info h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .contact-detail {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .contact-detail i {
            font-size: 20px;
            color: #ff6b6b;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: white;
            font-family: 'Poppins', sans-serif;
        }

        .contact-form button {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .contact-form button:hover {
            transform: translateY(-2px);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 40px 5%;
            background: #000;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .social-icons {
            margin-bottom: 20px;
        }

        .social-icons a {
            color: white;
            font-size: 24px;
            margin: 0 10px;
            transition: 0.3s;
            display: inline-block;
        }

        .social-icons a:hover {
            color: #ff6b6b;
            transform: translateY(-3px);
        }

        /* Loading Spinner */
        .loading-spinner {
            text-align: center;
            padding: 40px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 107, 107, 0.3);
            border-top: 3px solid #ff6b6b;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* No Products Message */
        .no-products {
            text-align: center;
            padding: 40px;
            color: #aaa;
        }

        /* ===== MOBILE RESPONSIVE - KEEPING 3 COLUMNS ===== */
        @media (max-width: 1024px) {
            .products-grid {
                gap: 20px;
            }
            
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }

            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 15px;
                padding: 20px 0;
            }

            .nav-links.show {
                display: flex;
            }

            .nav-links li {
                width: 100%;
                text-align: center;
            }

            .navbar {
                padding: 15px 20px;
            }

            .hero-content h1 {
                font-size: 1.8rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .about-content,
            .contact-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .stat-number {
                font-size: 1.8rem;
            }

            section {
                padding: 50px 5%;
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            /* KEEP 3 COLUMNS ON MOBILE - JUST SMALLER GAP */
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
            }
            
            .product-info {
                padding: 12px;
            }
            
            .product-info h3 {
                font-size: 0.9rem;
            }
            
            .product-info p {
                font-size: 0.7rem;
            }
            
            .product-price {
                font-size: 1rem;
            }
            
            .product-stock {
                font-size: 0.7rem;
            }
            
            .product-image {
                height: 120px;
            }
            
            .product-image i {
                font-size: 40px;
            }
        }

        @media (max-width: 600px) {
            .products-grid {
                gap: 10px;
            }
            
            .product-info {
                padding: 8px;
            }
            
            .product-info h3 {
                font-size: 0.8rem;
            }
            
            .product-price {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 1.5rem;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .logo h1 {
                font-size: 1.2rem;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            /* Still 3 columns on very small screens */
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
            }
            
            .product-info {
                padding: 6px;
            }
            
            .product-info h3 {
                font-size: 0.7rem;
            }
            
            .product-info p {
                font-size: 0.6rem;
            }
            
            .product-price {
                font-size: 0.8rem;
            }
            
            .product-stock {
                font-size: 0.6rem;
            }
            
            .product-image {
                height: 100px;
            }
            
            .product-image i {
                font-size: 35px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <h1>3RJ's <span>Auto Trading</span></h1>
        </div>
        <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
        </button>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home" onclick="closeMobileMenu()">Home</a></li>
            <li><a href="#services" onclick="closeMobileMenu()">Services</a></li>
            <li><a href="#products" onclick="closeMobileMenu()">Products</a></li>
            <li><a href="#about" onclick="closeMobileMenu()">About</a></li>
            <li><a href="#contact" onclick="closeMobileMenu()">Contact</a></li>
            <li><a href="login.php" class="login-btn-nav"><i class="fas fa-lock"></i> Staff Login</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Welcome to 3RJ's Auto Trading</h1>
            <p>Your Trusted Partner for Quality Auto Parts & Trading Solutions</p>
            <a href="#products" class="cta-button">Browse Products</a>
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

    <!-- Products Section - Dynamic from Database -->
    <section id="products" class="products">
        <h2 class="section-title">Our Products</h2>
        <div id="productsGrid" class="products-grid">
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p>Loading products...</p>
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
    <a href="https://www.google.com/maps/place/3RJ+Automotive+Repair+Services/@8.3716906,124.8495454,17z/data=!4m14!1m7!3m6!1s0x32ff97003ebaad8f:0xf9be776b08e61b6f!2s3RJ+Automotive+Repair+Services!8m2!3d8.3716853!4d124.8521203!16s%2Fg%2F11ln5hthmk!3m5!1s0x32ff97003ebaad8f:0xf9be776b08e61b6f!8m2!3d8.3716853!4d124.8521203!16s%2Fg%2F11ln5hthmk?entry=ttu&g_ep=EgoyMDI2MDUyNy4wIKXMDSoASAFQAw%3D%3D" 
       target="_blank" 
       rel="noopener noreferrer">
        Zone - 2 Manolo Fortich Bukidnon</a>
    </div>
                <div class="contact-detail">
                    <i class="fas fa-phone"></i>
                    <span>+639656511964</span>
                </div>
                <div class="contact-detail">
                    <i class="fas fa-envelope"></i>
                    <span>pnp306888@gmail.com</span>
                </div>
                <div class="contact-detail">
                    <i class="fas fa-clock"></i>
                    <span>Mon-Sat: 8:00 AM - 6:00 PM</span>
                </div>
            </div>
            <div class="contact-form">
                <form id="contactForm" onsubmit="sendContact(event)">
                    <input type="text" id="contactName" placeholder="Your Name" required>
                    <input type="email" id="contactEmail" placeholder="Your Email" required>
                    <input type="text" id="contactSubject" placeholder="Subject">
                    <textarea id="contactMessage" rows="5" placeholder="Your Message" required></textarea>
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
        // Mobile menu functions
        function toggleMobileMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('show');
        }

        function closeMobileMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.remove('show');
        }

        // Load products from database
        function loadProducts() {
            const productsGrid = document.getElementById('productsGrid');
            
            fetch('api/public_products.php')
                .then(response => {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(products => {
                    if (!products || products.length === 0) {
                        productsGrid.innerHTML = '<div class="no-products"><i class="fas fa-box-open" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>No products available at the moment.</div>';
                        return;
                    }
                    
                    // Filter only active products with stock > 0 for catalog view
                    const availableProducts = products.filter(p => p.status === 'active' && p.stock > 0);
                    
                    if (availableProducts.length === 0) {
                        productsGrid.innerHTML = '<div class="no-products"><i class="fas fa-box-open" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>No products available at the moment.</div>';
                        return;
                    }
                    
                    productsGrid.innerHTML = availableProducts.map(p => {
                        // Get image HTML
                        let imageHtml = '';
                        if (p.image && p.image !== '') {
                            let imgPath = p.image;
                            // Fix path for images
                            if (imgPath.startsWith('../')) {
                                imgPath = imgPath.substring(3);
                            }
                            if (!imgPath.startsWith('/')) {
                                imgPath = '/' + imgPath;
                            }
                            imageHtml = `<img src="${imgPath}" alt="${escapeHtml(p.name)}" onerror="this.parentElement.innerHTML='<i class=\'fas fa-oil-can\'></i>';">`;
                        } else {
                            imageHtml = '<i class="fas fa-oil-can"></i>';
                        }
                        
                        let stockClass = '';
                        let stockText = '';
                        if (p.stock <= 3) {
                            stockClass = 'low';
                            stockText = `⚠️ Only ${p.stock} left!`;
                        } else {
                            stockText = `✓ In Stock (${p.stock} units)`;
                        }
                        
                        return `
                            <div class="product-card">
                                <div class="product-image">
                                    ${imageHtml}
                                </div>
                                <div class="product-info">
                                    <h3>${escapeHtml(p.name)}</h3>
                                    <p>${escapeHtml(p.category_name || 'Auto Parts')}</p>
                                    <div class="product-price">₱${parseFloat(p.price).toLocaleString()}</div>
                                    <div class="product-stock ${stockClass}">${stockText}</div>
                                </div>
                            </div>
                        `;
                    }).join('');
                })
                .catch(error => {
                    console.error('Error loading products:', error);
                    productsGrid.innerHTML = '<div class="no-products"><i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 15px; display: block; color: #ff6b6b;"></i>Unable to load products. Please try again later.<br><br><button onclick="loadProducts()" style="padding: 10px 20px; background: #ff6b6b; border: none; border-radius: 5px; color: white; cursor: pointer;">Retry</button></div>';
                });
        }

        // Contact form handler
        function sendContact(event) {
            event.preventDefault();
            
            const name = document.getElementById('contactName').value;
            const email = document.getElementById('contactEmail').value;
            const subject = document.getElementById('contactSubject').value;
            const message = document.getElementById('contactMessage').value;
            
            alert(`Thank you ${name}! We have received your message and will get back to you soon.`);
            document.getElementById('contactForm').reset();
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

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

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navLinks = document.getElementById('navLinks');
            const menuBtn = document.querySelector('.mobile-menu-btn');
            
            if (window.innerWidth <= 768 && navLinks.classList.contains('show')) {
                if (!navLinks.contains(event.target) && !menuBtn.contains(event.target)) {
                    navLinks.classList.remove('show');
                }
            }
        });

        // Load products when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
        });
    </script>
</body>
</html>