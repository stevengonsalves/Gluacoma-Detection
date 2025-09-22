<style>
/* Footer Section */
.footer {
    background: linear-gradient(135deg, #2a2e7e, #1e1f4b);
    color: #ffffff;
    padding: 60px 5% 40px;
    position: relative;
    overflow: hidden;
    clip-path: polygon(0 5%, 100% 0, 100% 95%, 0 100%);
}

.footer::before {
    content: '';
    position: absolute;
    top: -50px;
    left: -50px;
    width: 150px;
    height: 150px;
    background: rgba(0, 196, 204, 0.1);
    border-radius: 50%;
    filter: blur(20px);
    animation: pulse 6s infinite ease-in-out;
}

.footer::after {
    content: '';
    position: absolute;
    bottom: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    background: rgba(255, 94, 98, 0.1);
    border-radius: 50%;
    filter: blur(20px);
    animation: pulse 8s infinite ease-in-out;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 40px;
    margin-bottom: 50px;
    position: relative;
    z-index: 2;
}

.footer-col h3 {
    font-size: 1.6rem;
    font-weight: 800;
    margin-bottom: 20px;
    color: #ffffff;
    position: relative;
    padding-bottom: 10px;
}

.footer-col h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: #00c4cc;
    transition: var(--transition);
}

.footer-links a {
    color: #d1d5db;
    text-decoration: none;
    display: block;
    margin-bottom: 12px;
    font-size: 1rem;
    transition: var(--transition);
}

.footer-links a:hover {
    color: #ffffff;
    transform: translateX(10px);
    text-shadow: 0 0 10px rgba(0, 196, 204, 0.5);
}

.footer-contact p {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    font-size: 1rem;
    color: #d1d5db;
}

.footer-contact i {
    color: #00c4cc;
    transition: var(--transition);
}

.footer-contact p:hover i {
    transform: rotate(15deg) scale(1.2);
}

.footer-newsletter {
    background: rgba(255, 255, 255, 0.05);
    padding: 20px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    box-shadow: var(--shadow);
}

.footer-newsletter h3 {
    font-size: 1.4rem;
    margin-bottom: 15px;
}

.footer-newsletter p {
    font-size: 0.9rem;
    color: #d1d5db;
    margin-bottom: 15px;
}

.footer-newsletter-form {
    display: flex;
    gap: 10px;
}

.footer-newsletter-input {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 25px;
    font-size: 1rem;
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
    outline: none;
}

.footer-newsletter-btn {
    padding: 12px 25px;
    background: #ff5e62;
    border: none;
    border-radius: 25px;
    color: #ffffff;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.footer-newsletter-btn:hover {
    background: #00c4cc;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 196, 204, 0.4);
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
    color: #ffffff;
    text-decoration: none;
    font-size: 1.2rem;
    transition: var(--transition);
    animation: float 3s infinite ease-in-out;
}

.social-icon:hover {
    background: #00c4cc;
    transform: translateY(-5px) scale(1.1);
    box-shadow: 0 0 15px rgba(0, 196, 204, 0.7);
}

.footer-bottom {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    font-size: 0.9rem;
    color: #d1d5db;
    margin-top: 30px;
    position: relative;
    z-index: 2;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* Responsive Design for Footer */
@media (max-width: 768px) {
    .footer-grid {
        grid-template-columns: 1fr;
    }

    .footer-newsletter-form {
        flex-direction: column;
    }

    .footer-newsletter-input, .footer-newsletter-btn {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .footer-col h3 {
        font-size: 1.4rem;
    }

    .social-icon {
        width: 35px;
        height: 35px;
    }
}
</style>
<footer class="footer">
    <div class="footer-grid">
        <div class="footer-col">
            <h3>Eyecare</h3>
            <p>Your ultimate destination for premium health products and wellness solutions.</p>
            <div class="footer-social">
                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h3>Quick Links</h3>
            <div class="footer-links">
                <a href="#">Shop Products</a>
                <a href="#">Special Offers</a>
                <a href="#">Track Order</a>
                <a href="#">Returns & Refunds</a>
            </div>
        </div>
        <div class="footer-col">
            <h3>Customer Support</h3>
            <div class="footer-links">
                <a href="#">FAQs</a>
                <a href="#">Contact Us</a>
                <a href="#">Live Chat</a>
                <a href="#">Shipping Info</a>
            </div>
        </div>
        <div class="footer-col">
            <h3>Contact Us</h3>
            <div class="footer-contact">
                <p><i class="fas fa-map-marker-alt"></i> 123 Wellness Lane, Health City</p>
                <p><i class="fas fa-phone-alt"></i> +1 (800) 555-1234</p>
                <p><i class="fas fa-envelope"></i> support@Eyecare.com</p>
            </div>
        </div>
        <div class="footer-col">
            <h3>Newsletter</h3>
            <p>Subscribe for exclusive offers and health tips!</p>
            <div class="footer-newsletter">
                <form class="footer-newsletter-form">
                    <input type="email" class="footer-newsletter-input" placeholder="Enter your email" required>
                    <button type="submit" class="footer-newsletter-btn">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2025 Eyecare. All Rights Reserved | <a href="#" style="color: #d1d5db; text-decoration: underline;">Privacy Policy</a> | <a href="#" style="color: #d1d5db; text-decoration: underline;">Terms of Service</a></p>
    </div>
</footer>