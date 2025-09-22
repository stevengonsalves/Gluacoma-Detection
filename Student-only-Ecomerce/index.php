<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch featured products
$featured_query = "SELECT p.*, pc.name AS category_name 
                  FROM products p 
                  LEFT JOIN product_categories pc ON p.category_id = pc.id 
                  WHERE p.status = 1 
                  LIMIT 6";
$featured_result = mysqli_query($conn, $featured_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eyecare - Revolutionize Your Health</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <style>
        :root {
            --primary: #2a2e7e; /* Deep Blue */
            --secondary: #00c4cc; /* Cyan */
            --accent: #ff5e62; /* Coral */
            --background: #f4f7fa; /* Light Gray */
            --text: #1a1d3e; /* Dark Navy */
            --light-text: #6b7280; /* Slate Gray */
            --white: #ffffff;
            --shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            --glow: 0 0 20px rgba(42, 46, 126, 0.3);
            --transition: all 0.4s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }

        body {
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: var(--white);
            overflow: hidden;
            padding: 0 5%;
        }

        .hero-content {
            text-align: center;
            z-index: 2;
            max-width: 800px;
        }

        .hero-title {
            font-size: 4.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 1.5s ease;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .hero-buttons .btn {
            padding: 14px 32px;
            font-weight: 700;
            border-radius: 40px;
            text-decoration: none;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: var(--secondary);
            color: var(--white);
            margin-right: 1.5rem;
        }

        .btn-secondary {
            background: var(--accent);
            color: var(--white);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: width 0.4s ease;
        }

        .btn:hover::before {
            width: 100%;
        }

        .btn-primary:hover, .btn-secondary:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        /* Particles Background */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            background: transparent;
            z-index: 1;
        }

        /* Section Styling */
        .section {
            padding: 80px 5%;
            position: relative;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--text);
            position: relative;
        }

        .section-title h2::after {
            content: '';
            width: 60px;
            height: 4px;
            background: var(--secondary);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            transition: var(--transition);
        }

        .section-title p {
            font-size: 1.1rem;
            color: var(--light-text);
            max-width: 700px;
            margin: 0 auto;
        }

        /* Featured Products Carousel */
        .products-carousel {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden;
        }

        .carousel-track {
            display: flex;
            transition: transform 0.5s ease;
        }

        .product-card {
            min-width: 300px;
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            margin: 0 15px;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .product-card::before {
            content: 'Featured';
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--accent);
            color: var(--white);
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 600;
            z-index: 2;
        }

        .product-image {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .product-info h3 {
            font-size: 1.4rem;
            color: var(--text);
            transition: var(--transition);
        }

        .product-card:hover .product-info h3 {
            color: var(--primary);
        }

        .price {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--secondary);
        }

        .product-actions form {
            display: flex;
            gap: 1rem;
        }

        .product-actions .btn {
            flex: 1;
            padding: 10px;
            border-radius: 25px;
            font-weight: 600;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 3;
        }

        .carousel-nav button {
            background: var(--white);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .carousel-nav button:hover {
            background: var(--secondary);
            color: var(--white);
        }

        /* Why Choose Us Section */
        .why-choose-us {
            background: linear-gradient(135deg, #f8f9fb, var(--background));
        }

        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            color: var(--secondary);
            text-shadow: var(--glow);
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--text);
        }

        /* Testimonials Section */
        .testimonials {
            background: var(--white);
        }

        .testimonials-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .testimonials-track {
            display: flex;
            transition: transform 0.5s ease;
        }

        .testimonial-card {
            min-width: 100%;
            background: var(--background);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        .testimonial-text {
            font-size: 1.2rem;
            color: var(--light-text);
            margin-bottom: 1.5rem;
            font-style: italic;
        }

        .testimonial-author {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text);
        }

        .testimonials-nav {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .testimonials-nav .dot {
            width: 12px;
            height: 12px;
            background: var(--light-text);
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
        }

        .testimonials-nav .dot.active {
            background: var(--secondary);
            transform: scale(1.2);
        }

        /* Health Tips Section */
        .health-tips {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            clip-path: polygon(0 0, 100% 15%, 100% 100%, 0 85%);
        }

        .tips-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .tip-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            backdrop-filter: blur(5px);
            transition: var(--transition);
        }

        .tip-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.2);
        }

        .tip-card h3 {
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }

        .tip-card p {
            opacity: 0.9;
        }

        /* Newsletter Section */
        .newsletter {
            padding: 60px 5%;
            background: var(--white);
            text-align: center;
        }

        .newsletter h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--text);
        }

        .newsletter p {
            font-size: 1.1rem;
            color: var(--light-text);
            margin-bottom: 2rem;
        }

        .newsletter-form {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
            border-radius: 40px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .newsletter-input {
            flex: 1;
            padding: 15px;
            border: none;
            font-size: 1rem;
        }

        .newsletter-btn {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 15px 30px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .newsletter-btn:hover {
            background: var(--secondary);
        }

        /* Footer Section */
        .footer {
            background: var(--primary);
            color: var(--white);
            padding: 60px 5% 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-col h3 {
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .footer-col h3::after {
            content: '';
            width: 40px;
            height: 3px;
            background: var(--secondary);
            position: absolute;
            bottom: -5px;
            left: 0;
        }

        .footer-links a {
            color: var(--light-text);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--white);
            transform: translateX(5px);
        }

        .footer-social {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-decoration: none;
            transition: var(--transition);
        }

        .social-icon:hover {
            background: var(--secondary);
            transform: translateY(-5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* CTA Section */
        .cta {
            padding: 80px 5%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            text-align: center;
            color: var(--white);
            clip-path: polygon(0 0, 100% 15%, 100% 100%, 0 85%);
        }

        .cta h2 {
            font-size: 2.8rem;
            margin-bottom: 1rem;
        }

        .cta p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-100px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-title {
                font-size: 3.5rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .products-carousel {
                max-width: 900px;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 60px 5%;
            }

            .hero-title {
                font-size: 2.8rem;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 1rem;
            }

            .products-carousel {
                max-width: 600px;
            }

            .product-card {
                min-width: 250px;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .products-carousel {
                max-width: 100%;
            }

            .product-card {
                min-width: 200px;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .cta h2 {
                font-size: 2rem;
            }

            .newsletter-form {
                flex-direction: column;
                gap: 10px;
            }

            .newsletter-input, .newsletter-btn {
                width: 100%;
                border-radius: 25px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div id="particles-js"></div>
        <div class="hero-content">
            <h1 class="hero-title">Eyecare - Your Health Revolution</h1>
            <p class="hero-subtitle">Unlock a world of wellness with premium products and expert care.</p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-primary">Shop Now</a>
                <a href="auth/register.php" class="btn btn-secondary">Join Us</a>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="section">
        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Explore our top picks for a healthier you.</p>
        </div>
        <div class="products-carousel">
            <div class="carousel-track">
                <?php
                if ($featured_result && mysqli_num_rows($featured_result) > 0) {
                    while ($product = mysqli_fetch_assoc($featured_result)) {
                        ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($product['image'] ?? 'assets/images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                                <div class="product-actions">
                                    <form method="POST" action="">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" name="add_to_cart" class="btn btn-primary">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p style="text-align: center; color: var(--light-text);">No featured products available.</p>';
                }
                ?>
            </div>
            <div class="carousel-nav">
                <button id="prevBtn"><i class="fas fa-chevron-left"></i></button>
                <button id="nextBtn"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="section why-choose-us">
        <div class="section-title">
            <h2>Why Choose Eyecare?</h2>
            <p>We’re committed to providing the best healthcare solutions for you.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-heartbeat feature-icon"></i>
                <h3>Premium Quality</h3>
                <p>All our products are sourced from trusted brands, ensuring top-notch quality for your health.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-truck feature-icon"></i>
                <h3>Fast Delivery</h3>
                <p>Enjoy swift and reliable delivery to your doorstep, anywhere, anytime.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-shield-alt feature-icon"></i>
                <h3>Secure Shopping</h3>
                <p>Shop with confidence with our secure payment gateways and privacy protection.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials">
        <div class="section-title">
            <h2>What Our Customers Say</h2>
            <p>Hear from those who trust Eyecare for their wellness needs.</p>
        </div>
        <div class="testimonials-container">
            <div class="testimonials-track">
                <div class="testimonial-card">
                    <p class="testimonial-text">"Eyecare has transformed how I manage my health. Their products are top-quality, and the delivery is always on time!"</p>
                    <p class="testimonial-author">Sarah L.</p>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"I love the ease of ordering and the variety of products available. Eyecare is my go-to for all health needs."</p>
                    <p class="testimonial-author">James K.</p>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"Fantastic service! The customer support team was super helpful in guiding me to the right products."</p>
                    <p class="testimonial-author">Emily R.</p>
                </div>
            </div>
            <div class="testimonials-nav">
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
        </div>
    </section>

    <!-- Health Tips Section -->
    <section class="section health-tips">
        <div class="section-title">
            <h2>Health Tips for You</h2>
            <p>Stay healthy with these quick tips from our experts.</p>
        </div>
        <div class="tips-grid">
            <div class="tip-card">
                <h3>Stay Hydrated</h3>
                <p>Drink at least 8 glasses of water daily to keep your body functioning at its best.</p>
            </div>
            <div class="tip-card">
                <h3>Balanced Diet</h3>
                <p>Incorporate fruits, vegetables, and whole grains into your meals for optimal nutrition.</p>
            </div>
            <div class="tip-card">
                <h3>Regular Exercise</h3>
                <p>Aim for at least 30 minutes of physical activity daily to boost your health and mood.</p>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <h2>Stay in the Loop</h2>
        <p>Subscribe to our newsletter for the latest health tips, product updates, and exclusive offers.</p>
        <form class="newsletter-form">
            <input type="email" class="newsletter-input" placeholder="Enter your email">
            <button type="submit" class="newsletter-btn">Subscribe</button>
        </form>
    </section>

    <!-- Call to Action -->
    <section class="cta">
        <h2>Transform Your Health Today!</h2>
        <p>Join the Eyecare revolution and experience premium care.</p>
        <a href="register.php" class="btn btn-secondary">Get Started</a>
    </section>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>Eyecare</h3>
                <p>Your trusted partner for premium healthcare products and wellness solutions.</p>
                <div class="footer-social">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Shop</h3>
                <div class="footer-links">
                    <a href="#">Medical Supplies</a>
                    <a href="#">Health Supplements</a>
                    <a href="#">Personal Care</a>
                    <a href="#">First Aid Kits</a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Support</h3>
                <div class="footer-links">
                    <a href="#">FAQs</a>
                    <a href="#">Shipping & Returns</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Contact Us</h3>
                <div class="footer-links">
                    <p>Email: support@Eyecare.com</p>
                    <p>Phone: +1 (800) 555-1234</p>
                    <p>Address: 123 Health St, Wellness City</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Eyecare. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Particles.js Configuration
        particlesJS('particles-js', {
            particles: {
                number: { value: 80, density: { enable: true, value_area: 800 } },
                color: { value: '#00c4cc' },
                shape: { type: 'circle' },
                opacity: { value: 0.5, random: true },
                size: { value: 3, random: true },
                line_linked: { enable: false },
                move: { enable: true, speed: 2, direction: 'none', random: true, straight: false }
            },
            interactivity: {
                events: { onhover: { enable: true, mode: 'repulse' } },
                modes: { repulse: { distance: 100, duration: 0.4 } }
            },
            retina_detect: true
        });

        // GSAP and ScrollTrigger Animations
        gsap.registerPlugin(ScrollTrigger);

        // Hero Animation
        gsap.from('.hero-title', {
            opacity: 0,
            y: 50,
            duration: 1.2,
            delay: 0.3,
            ease: 'power3.out'
        });

        gsap.from('.hero-subtitle', {
            opacity: 0,
            y: 30,
            duration: 1.2,
            delay: 0.6,
            ease: 'power3.out'
        });

        gsap.from('.hero-buttons', {
            opacity: 0,
            y: 50,
            duration: 1.2,
            delay: 0.9,
            ease: 'power3.out'
        });

        // Product Carousel
        let currentSlide = 0;
        const slides = document.querySelectorAll('.product-card');
        const track = document.querySelector('.carousel-track');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        function updateCarousel() {
            const slideWidth = slides[0].offsetWidth + 30; // Including margin
            track.style.transform = `translateX(-${currentSlide * slideWidth}px)`;
        }

        nextBtn.addEventListener('click', () => {
            if (currentSlide < slides.length - 3) { // Show 3 cards at a time
                currentSlide++;
            } else {
                currentSlide = 0;
            }
            updateCarousel();
        });

        prevBtn.addEventListener('click', () => {
            if (currentSlide > 0) {
                currentSlide--;
            } else {
                currentSlide = slides.length - 3;
            }
            updateCarousel();
        });

        // Testimonial Slider
        let testimonialSlide = 0;
        const testimonialSlides = document.querySelectorAll('.testimonial-card');
        const testimonialsTrack = document.querySelector('.testimonials-track');
        const dots = document.querySelectorAll('.testimonials-nav .dot');

        function updateTestimonials() {
            testimonialsTrack.style.transform = `translateX(-${testimonialSlide * 100}%)`;
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === testimonialSlide);
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                testimonialSlide = index;
                updateTestimonials();
            });
        });

        setInterval(() => {
            testimonialSlide = (testimonialSlide + 1) % testimonialSlides.length;
            updateTestimonials();
        }, 5000);

        // Scroll Animations
        gsap.utils.toArray('.product-card, .feature-card, .tip-card').forEach((card, index) => {
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 80%',
                    toggleActions: 'play none none reverse'
                },
                opacity: 0,
                y: 100,
                duration: 0.8,
                delay: index * 0.1,
                ease: 'back.out(1.7)'
            });
        });

        gsap.from('.section-title', {
            scrollTrigger: {
                trigger: '.section-title',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            opacity: 0,
            y: 50,
            duration: 0.8,
            ease: 'power3.out'
        });

        // Window Resize Handler
        window.addEventListener('resize', updateCarousel);
    </script>
</body>
</html>

<?php $conn->close(); ?>