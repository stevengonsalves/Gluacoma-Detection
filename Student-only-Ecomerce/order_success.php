<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth_check.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Add validation to ensure order exists and belongs to user
if ($order_id > 0) {
    $stmt = $conn->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        header("Location: orders.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --success-color: #2ecc71;
            --primary-color: #3498db;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .success-container {
            max-width: 600px;
            margin: 50px auto;
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            animation: slideIn 0.8s ease-out;
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: var(--success-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            position: relative;
            animation: scaleIn 0.5s ease-out 0.3s both;
        }

        .success-icon::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid var(--success-color);
            animation: ripple 1.5s ease-out infinite;
        }

        .success-icon i {
            color: white;
            font-size: 50px;
            animation: checkmark 0.5s ease-out 0.8s both;
        }

        h1 {
            color: var(--dark-color);
            font-size: 2.5rem;
            margin-bottom: 20px;
            animation: fadeInUp 0.5s ease-out 1s both;
        }

        .order-number {
            background: linear-gradient(135deg, var(--primary-color), var(--success-color));
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 1.2rem;
            display: inline-block;
            margin: 20px 0;
            animation: fadeInUp 0.5s ease-out 1.2s both;
        }

        .success-message {
            color: #666;
            font-size: 1.1rem;
            margin: 20px 0;
            line-height: 1.6;
            animation: fadeInUp 0.5s ease-out 1.4s both;
        }

        .btn-container {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
            animation: fadeInUp 0.5s ease-out 1.6s both;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--success-color));
            color: white;
        }

        .btn-secondary {
            background: var(--light-color);
            color: var(--dark-color);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #f1c40f;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }

        @keyframes checkmark {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes ripple {
            0% {
                transform: scale(1);
                opacity: 0.4;
            }
            100% {
                transform: scale(1.4);
                opacity: 0;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes confettiFall {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h1>Order Successful!</h1>
        
        <div class="order-number">
            Order #<?php echo $order_id; ?>
        </div>
        
        <p class="success-message">
            Thank you for your purchase! Your order has been successfully placed and is being processed.
            You will receive a confirmation email shortly with your order details.
        </p>
        
        <div class="btn-container">
            <a href="order_details.php?id=<?php echo $order_id; ?>" class="btn btn-secondary">
                <i class="fas fa-file-alt"></i>
                View Order
            </a>
            <a href="products.php" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i>
                Continue Shopping
            </a>
        </div>
    </div>

    <script>
        // Create confetti effect
        function createConfetti() {
            const colors = ['#f1c40f', '#e74c3c', '#3498db', '#2ecc71', '#9b59b6'];
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.top = -20 + 'px';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
                confetti.style.animation = `confettiFall ${Math.random() * 2 + 1}s linear forwards`;
                document.querySelector('.success-container').appendChild(confetti);
            }
        }

        // Call confetti effect when page loads
        window.onload = function() {
            createConfetti();
            // Create new confetti every 3 seconds
            setInterval(createConfetti, 3000);
        };
    </script>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>