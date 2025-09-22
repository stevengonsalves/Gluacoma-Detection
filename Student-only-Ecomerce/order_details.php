<?php



require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth_check.php';

// Check if user is logged in and is a patient
checkAuth();
checkRole(['patient']);

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$order_id) {
    header("Location: " . url('orders.php'));
    exit();
}

// Get order details
$order_query = "SELECT o.* 
                FROM orders o 
                WHERE o.id = '$order_id' AND o.user_id = '$user_id'";
$order_result = $conn->query($order_query);
$order = $order_result->fetch_assoc();

if (!$order) {
    header("Location: " . url('orders.php'));
    exit();
}

// Get order items
$items_query = "SELECT oi.*, p.name 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = '$order_id'";
$items_result = $conn->query($items_query);

require_once 'includes/header.php';
?>

<link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>">

<style>
    :root {
        --primary-color:rgb(37, 157, 237);
        --secondary-color:rgb(64, 208, 221);
        --dark-color: #2c3e50;
        --light-color: #ecf0f1;
        --success-color: #27ae60;
        --warning-color: #f1c40f;
        --danger-color: #e74c3c;
        --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        animation: fadeIn 0.8s ease-out;
    }

    .page-title {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        padding-bottom: 15px;
        color: var(--dark-color);
        animation: slideDown 0.5s ease-out;
    }

    .page-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        border-radius: 2px;
    }

    .order-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }

    .order-info, .order-items {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--shadow);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: slideUp 0.5s ease-out;
    }

    .order-info:hover, .order-items:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .section-title {
        color: var(--dark-color);
        font-size: 1.5rem;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--light-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--primary-color);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .info-item {
        padding: 15px;
        border-radius: 12px;
        background: var(--light-color);
        transition: transform 0.3s ease;
    }

    .info-item:hover {
        transform: scale(1.05);
    }

    .info-label {
        color: var(--dark-color);
        font-size: 0.9rem;
        margin-bottom: 5px;
        opacity: 0.8;
    }

    .info-value {
        color: var(--dark-color);
        font-size: 1.1rem;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        text-transform: uppercase;
    }

    .status-pending { background: #fff3cd; color: #856404; }
    .status-processing { background: #cce5ff; color: #004085; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }

    .table-container {
        overflow-x: auto;
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
    }

    .table th {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 15px;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 1px;
    }

    .table td {
        padding: 15px;
        border-bottom: 1px solid var(--light-color);
        color: var(--dark-color);
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background: rgba(46, 204, 113, 0.05);
        transform: scale(1.01);
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 25px;
        background: linear-gradient(135deg, var(--secondary-color), var(--dark-color));
        color: white;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        margin-top: 20px;
    }

    .back-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideDown {
        from { 
            opacity: 0;
            transform: translateY(-30px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from { 
            opacity: 0;
            transform: translateY(30px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .container {
            margin: 20px auto;
        }
        
        .order-container {
            grid-template-columns: 1fr;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container">
    <h1 class="page-title">Order Details #<?php echo $order['id']; ?></h1>
    
    <div class="order-container">
        <div class="order-info">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>
                Order Information
            </h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Total Amount</div>
                    <div class="info-value">$<?php echo number_format($order['total_amount'], 2); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="status-badge status-<?php echo strtolower($order['status']); ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Payment Status</div>
                    <div class="status-badge status-<?php echo strtolower($order['payment_status']); ?>">
                        <?php echo ucfirst($order['payment_status']); ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Order Date</div>
                    <div class="info-value"><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></div>
                </div>
            </div>

            <div class="info-item" style="margin-top: 20px;">
                <div class="info-label">Shipping Address</div>
                <div class="info-value"><?php echo htmlspecialchars($order['shipping_address'] ?: 'Not provided'); ?></div>
            </div>
            
            <div class="info-item" style="margin-top: 20px;">
                <div class="info-label">Payment Method</div>
                <div class="info-value"><?php echo htmlspecialchars($order['payment_method'] ?: 'Not provided'); ?></div>
            </div>
        </div>

        <div class="order-items">
            <h3 class="section-title">
                <i class="fas fa-shopping-basket"></i>
                Purchased Items
            </h3>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $items_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <a href="<?php echo url('orders.php'); ?>" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Back to Orders
    </a>
</div>

<?php require_once 'includes/footer.php'; ?>