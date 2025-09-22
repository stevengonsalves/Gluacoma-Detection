<?php
// Check if a session is not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in and set the $user_id
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Get cart count
if ($user_id) {
    $cart_count_query = "SELECT COUNT(*) as count FROM cart WHERE user_id = '$user_id'";
    $cart_count_result = mysqli_query($conn, $cart_count_query);
    $cart_count_row = mysqli_fetch_assoc($cart_count_result);
    $cart_count = $cart_count_row['count'];
} else {
    $cart_count = 0;
}

// Buffer the output
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Your Health, Our Priority</title>
    <link rel="stylesheet" href="<?php echo url('assets/css/header-footer.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="announcement-bar">
            <p>Free Delivery on Orders Above $99 | 24/7 Support</p>
        </div>
        <nav class="nav-container">
            <div class="logo-container">
                <a href="<?php echo url('index.php'); ?>" class="brand-name">
                    <i class="fas fa-heartbeat"></i>
                    Eye<span>Care</span>
                </a>
            </div>
            
            <div class="nav-links">
                <a href="<?php echo url('index.php'); ?>" class="nav-link">
                    Home
                </a>
                <a href="<?php echo url('products.php'); ?>" class="nav-link">
                     Products
                </a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="<?php echo url('admin/dashboard.php'); ?>" class="nav-link">
                            Admin Panel
                        </a>
                    <?php endif; ?>

                    <?php if ($_SESSION['user_role'] === 'patient'): ?>
                        <a href="<?php echo url('patient/dashboard.php'); ?>" class="nav-link">
                             Dashboard
                        </a>
                        <a href="http://127.0.0.1:5001" target="_blank" class="nav-link">
                             Glucoma Detection
                        </a>
                    <?php endif; ?>

                    <?php if ($_SESSION['user_role'] === 'doctor'): ?>
                        <a href="<?php echo url('doctor/doctor_dashboard.php'); ?>" class="nav-link">
                             Doctor Dashboard
                        </a>
                        
                    <?php endif; ?>

                    <a href="<?php echo url('orders.php'); ?>" class="nav-link">
                         Orders
                    </a>
                    
                    
                    <a href="<?php echo url('cart.php'); ?>" class="nav-link cart-icon">
                        
                        <span class="cart-count"><?php echo $cart_count; ?></span>Cart
                    </a>

                    <div class="user-menu">
                        <button class="user-menu-btn">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-dropdown">
                            
                            <a href="<?php echo url('auth/logout.php'); ?>">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo url('auth/login.php'); ?>" class="nav-link login-btn">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="<?php echo url('auth/register.php'); ?>" class="nav-link register-btn">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                <?php endif; ?>
            </div>

            <button class="mobile-menu-btn">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>
    <main>

    <style>
        .main-header {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .announcement-bar {
            background: linear-gradient(90deg, #2a2e7e, #00c4cc);
            color: white;
            text-align: center;
            padding: 8px;
            font-size: 0.9rem;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .brand-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2a2e7e;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .brand-name span {
            color: #00c4cc;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-link {
            color: #1e293b;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #2a2e7e;
        }

        .cart-icon {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #00c4cc;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }

        .user-menu {
            position: relative;
        }

        .user-menu-btn {
            background: none;
            border: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            color: #1e293b;
            font-weight: 500;
            padding: 0.5rem;
        }

        .user-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 0.5rem;
            min-width: 200px;
            display: none;
        }

        .user-menu:hover .user-dropdown {
            display: block;
        }

        .user-dropdown a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            color: #1e293b;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .user-dropdown a:hover {
            background: #f8fafc;
            color: #2a2e7e;
        }

        .login-btn, .register-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .login-btn {
            background: #2a2e7e;
            color: white !important;
        }

        .register-btn {
            background: #00c4cc;
            color: white !important;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                padding: 1rem;
                flex-direction: column;
                align-items: stretch;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-menu-btn {
                display: block;
            }
        }
    </style>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const navLinks = document.querySelector('.nav-links');
            const body = document.body;
            
            if(mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', function() {
                    this.classList.toggle('active');
                    navLinks.classList.toggle('active');
                    body.classList.toggle('menu-open');
                });
            }

            // Add animation delay to menu items
            const navItems = document.querySelectorAll('.nav-link');
            navItems.forEach((item, index) => {
                item.style.setProperty('--item-index', index);
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                if (!event.target.closest('.nav-links') && 
                    !event.target.closest('.mobile-menu-btn') && 
                    navLinks.classList.contains('active')) {
                    navLinks.classList.remove('active');
                    mobileMenuBtn.classList.remove('active');
                    body.classList.remove('menu-open');
                }
            });
        });
    </script>
