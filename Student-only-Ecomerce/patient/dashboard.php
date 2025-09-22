<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

// Verify user is logged in and is a patient
checkAuth();
checkRole(['patient']);

$user_id = $_SESSION['user_id'];

// Fetch recent orders
$orders_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($orders_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_orders = $stmt->get_result();



// Fetch user details
$user_sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_details = $stmt->get_result()->fetch_assoc();
?>

<!-- Add page-specific CSS -->
<link rel="stylesheet" href="<?php echo url('assets/css/dashboard.css'); ?>">

<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard - Medical E-commerce</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/patient_dashboard.css">
</head>
  
<style>
        :root {
            --primary-color:rgb(72, 164, 250);
            --secondary-color:rgb(12, 106, 230);
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --card-bg: rgba(255, 255, 255, 0.9);
            --transition-speed: 0.3s;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            font-family: 'Poppins', sans-serif;
            color: var(--dark-color);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><circle cx="30" cy="30" r="20" fill="%234cc9f0" opacity="0.1"/><circle cx="70" cy="70" r="30" fill="%234361ee" opacity="0.1"/><circle cx="50" cy="50" r="25" fill="%233a0ca3" opacity="0.1"/></svg>');
            background-size: 100% 100%;
            opacity: 0.3;
            z-index: -1;
            animation: pulse 15s infinite alternate;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            100% {
                transform: scale(1.1);
            }
        }



.nav-item {
    display: flex;
    align-items: center;
            padding: 14px 18px;
            color: var(--light-color);
    text-decoration: none;
            border-radius: 12px;
            transition: all var(--transition-speed) ease;
    opacity: 0;
            animation: slideInLeft 0.5s ease forwards;
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, rgba(255,255,255,0.1), transparent);
            transition: width 0.4s ease;
            z-index: -1;
        }

        .nav-item:hover::before {
            width: 100%;
}

.nav-item i {
            margin-right: 15px;
            width: 22px;
    text-align: center;
            font-size: 1.2rem;
            color: var(--accent-color);
            transition: transform var(--transition-speed) ease;
}

.nav-item span {
            font-size: 1.05rem;
            font-weight: 500;
            letter-spacing: 0.3px;
}

/* Add delay to each nav item for staggered animation */
.nav-item:nth-child(1) { animation-delay: 0.1s; }
.nav-item:nth-child(2) { animation-delay: 0.2s; }
.nav-item:nth-child(3) { animation-delay: 0.3s; }
.nav-item:nth-child(4) { animation-delay: 0.4s; }
.nav-item:nth-child(5) { animation-delay: 0.5s; }
.nav-item:nth-child(6) { animation-delay: 0.6s; }

.nav-item:hover {
            background: rgba(255,255,255,0.15);
    transform: translateX(5px);
}

        .nav-item:hover i {
            transform: scale(1.2);
        }

.nav-item.active {
    background: rgba(255,255,255,0.2);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 4px solid var(--accent-color);
        }

        .nav-item.active i {
            color: var(--light-color);
        }

        /* Enhanced Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
            margin-left: 280px;
            transition: margin-left var(--transition-speed) ease;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease;
        }

        .dashboard-header h1 {
            font-size: 2.8rem;
            margin-bottom: 15px;
            /* color: var(--light-color); */
            color: #4cc9f0;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .dashboard-header p {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.9);
            font-weight: 300;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            animation: fadeIn 1s ease;
        }

        .dashboard-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all var(--transition-speed) ease;
            transform: translateY(30px);
            opacity: 0;
            animation: slideInUp 0.6s ease forwards;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .dashboard-card:nth-child(1) { animation-delay: 0.1s; }
        .dashboard-card:nth-child(2) { animation-delay: 0.2s; }
        .dashboard-card:nth-child(3) { animation-delay: 0.3s; }
        .dashboard-card:nth-child(4) { animation-delay: 0.4s; }

        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .dashboard-card h3 {
            font-size: 1.6rem;
            margin-bottom: 15px;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 10px;
        }

        .dashboard-card h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 3px;
        }

        .dashboard-card p {
            font-size: 1.05rem;
            margin-bottom: 25px;
            color: #555;
            line-height: 1.6;
        }

        .profile-info {
            color: #444;
            line-height: 1.8;
        }

        .profile-info p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .profile-info p strong {
            min-width: 80px;
            display: inline-block;
            color: var(--secondary-color);
        }

        .btn {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            font-weight: 500;
            font-size: 1rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--secondary-color), var(--accent-color));
            transition: all 0.4s ease;
            z-index: -1;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }

        .btn:hover::before {
            left: 0;
        }

        /* Card icons */
        .card-icon {
            font-size: 2.5rem;
            color: var(--accent-color);
            margin-bottom: 15px;
            display: inline-block;
            animation: pulse 2s infinite;
        }

        /* Custom scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
}

/* Animations */
@keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
    from {
        opacity: 0;
                transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

        @keyframes slideInLeft {
    from {
        opacity: 0;
                transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

        /* Responsive styles */
        @media (max-width: 992px) {
 
    .main-content {
        margin-left: 80px;
    }

            .dashboard-header h1 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-header h1 {
                font-size: 1.8rem;
            }

            .dashboard-header p {
                font-size: 1.1rem;
            }
        }

        /* Notification badge */
        .notification-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent-color);
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
            animation: pulse 2s infinite;
}
    </style>
<body>
  





        <!-- Remove sidebar and keep only main content -->
            <div class="dashboard-header">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
                <p>Manage your healthcare journey with ease</p>
        </div>

        <div class="dashboard-grid">
            <!-- Profile Summary Card -->
            <div class="dashboard-card">
                <i class="fas fa-user-circle card-icon"></i>
                <h3>Profile Information</h3>
                <div class="profile-info">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($user_details['name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user_details['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user_details['phone']); ?></p>
                </div>
            </div>

            <!-- Recent Orders Card -->
            <div class="dashboard-card">
                <i class="fas fa-shopping-bag card-icon"></i>
                <h3>Recent Orders</h3>
                <div class="recent-orders">
                    <?php if ($recent_orders->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?php echo $order['id']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                            <td><span class="status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <a href="../orders.php" class="btn">View All Orders</a>
                    <?php else: ?>
                        <p>No orders found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php require_once '../includes/footer.php'; ?>
</body>
</html>

<?php
require_once '../includes/footer.php';
?>
