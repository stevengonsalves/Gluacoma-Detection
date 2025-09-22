<?php
require_once '../../includes/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth_check.php';

// Perform auth checks
checkAuth();
checkRole(['admin']);

// Handle order status update
if (isset($_POST['mark_completed'])) {
    $order_id = intval($_POST['order_id']);
    $update_query = "UPDATE orders SET status = 'completed' WHERE id = '$order_id'";
    if ($conn->query($update_query)) {
        $success_message = "Order #$order_id marked as completed successfully!";
    } else {
        $error_message = "Failed to update order status: " . $conn->error;
    }
}

// Get all orders from the order_details view
$sql = "SELECT * FROM order_details ORDER BY order_date DESC";
$result = $conn->query($sql);

require_once '../../includes/header.php';
?>

<link rel="stylesheet" href="<?php echo url('assets/css/admin.css'); ?>">
<link rel="stylesheet" href="<?php echo url('assets/css/admin_sidebar.css'); ?>">


<div class="admin-container">
    <!-- Sidebar -->
    <?php include '../../includes/admin_sidebar.php'; ?>
    <!-- Main Content -->
    <main class="admin-main">
        <div class="admin-header">
            <h1>Manage Orders</h1>
            <div class="admin-user">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="<?php echo url('auth/logout.php'); ?>" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="alert success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <div class="alert error">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="content-card">
            <div class="card-header">
                <h2>All Orders</h2>
            </div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['order_id']; ?></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge <?php echo strtolower($order['order_status']); ?>">
                                        <?php echo ucfirst($order['order_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo ucfirst($order['payment_status']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <a href="<?php echo url('admin/orders/order_details.php?id=' . $order['order_id']); ?>" 
                                       class="action-btn">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <?php if ($order['order_status'] === 'processing'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                            <button type="submit" name="mark_completed" 
                                                    class="action-btn success-btn" 
                                                    onclick="return confirm('Mark this order as completed?');">
                                                <i class="fas fa-check"></i> Mark Completed
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<style>
    .admin-container {
        display: flex;
        min-height: 100vh;
        background: #f8fafc;
    }

    .admin-main {
        flex: 1;
        padding: 2rem;
        margin-left: 250px;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .admin-header h1 {
        font-size: 2rem;
        color: #1e293b;
        font-weight: 700;
    }

    .content-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, #2a2e7e, #00c4cc);
        color: white;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header h2 {
        font-size: 1.4rem;
        margin: 0;
    }

    .table-responsive {
        overflow-x: auto;
        padding: 1rem;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .admin-table th {
        background: #f8fafc;
        padding: 1.2rem 1rem;
        text-align: left;
        font-weight: 600;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
    }

    .admin-table td {
        padding: 1.2rem 1rem;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }

    .admin-table tr:hover {
        background: #f8fafc;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 500;
        display: inline-block;
    }

    .status-badge.pending {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-badge.processing {
        background: #ecfeff;
        color: #0891b2;
    }

    .status-badge.completed {
        background: #f0fdf4;
        color: #15803d;
    }

    .status-badge.cancelled {
        background: #fef2f2;
        color: #dc2626;
    }

    .action-btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0.25rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .action-btn {
        background: #e0f2fe;
        color: #0ea5e9;
    }

    .action-btn:hover {
        background: #bae6fd;
        transform: translateY(-2px);
    }

    .action-btn.success-btn {
        background: #dcfce7;
        color: #16a34a;
    }

    .action-btn.success-btn:hover {
        background: #bbf7d0;
    }

    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .alert.success {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .alert.error {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .logout-btn {
        background: #fee2e2;
        color: #dc2626;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }

    .logout-btn:hover {
        background: #fecaca;
        transform: translateY(-2px);
    }

    @media (max-width: 1024px) {
        .admin-main {
            margin-left: 0;
        }
    }

    @media (max-width: 768px) {
        .admin-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .admin-user {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .action-btn {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 640px) {
        .admin-main {
            padding: 1rem;
        }

        .table-responsive {
            margin: 0 -1rem;
        }
    }
</style>

<?php require_once '../../includes/footer.php'; ?>