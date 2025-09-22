<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth_check.php';

// Check if user is logged in and is a patient
checkAuth();
checkRole(['patient']);

$user_id = $_SESSION['user_id'];

// Fetch patient profile from both users and patients tables
$stmt = $conn->prepare("
    SELECT u.name, u.email, u.phone, p.medical_history, p.insurance_details 
    FROM users u 
    LEFT JOIN patients p ON u.id = p.user_id 
    WHERE u.id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$profile_result = $stmt->get_result();
$patient_profile = $profile_result->fetch_assoc() ?: [
    'name' => '', 
    'email' => '', 
    'phone' => '', 
    'medical_history' => '', 
    'insurance_details' => ''
];
$stmt->close();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $medical_history = $_POST['medical_history'];
    $insurance_details = $_POST['insurance_details'];

    $conn->begin_transaction();
    try {
        // Update users table
        $stmt = $conn->prepare("
            UPDATE users 
            SET name = ?, email = ?, phone = ? 
            WHERE id = ?
        ");
        $stmt->bind_param("sssi", $name, $email, $phone, $user_id);
        $stmt->execute();
        $stmt->close();

        // Update or insert into patients table
        $stmt = $conn->prepare("
            UPDATE patients 
            SET medical_history = ?, insurance_details = ? 
            WHERE user_id = ?
        ");
        $stmt->bind_param("ssi", $medical_history, $insurance_details, $user_id);
        $affected_rows = $stmt->execute() ? $stmt->affected_rows : 0;
        $stmt->close();

        // If no row was updated (i.e., no profile exists), insert one
        if ($affected_rows == 0) {
            $stmt = $conn->prepare("
                INSERT INTO patients (user_id, medical_history, insurance_details) 
                VALUES (?, ?, ?)
            ");
            $stmt->bind_param("iss", $user_id, $medical_history, $insurance_details);
            $stmt->execute();
            $stmt->close();
        }

        $conn->commit();
        $message = "Profile updated successfully!";
        $alert_class = "alert-success";

        // Refresh profile data after update
        $stmt = $conn->prepare("
            SELECT u.name, u.email, u.phone, p.medical_history, p.insurance_details 
            FROM users u 
            LEFT JOIN patients p ON u.id = p.user_id 
            WHERE u.id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $profile_result = $stmt->get_result();
        $patient_profile = $profile_result->fetch_assoc();
        $stmt->close();
    } catch (Exception $e) {
        $conn->rollback();
        $message = "Error: " . $e->getMessage();
        $alert_class = "alert-danger";
    }
}

require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>">
      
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

        .dashboard-container {
            display: flex;
            position: relative;
        }

        /* Enhanced Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 25px 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100vh;
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            z-index: 100;
        }

        .sidebar:hover {
            width: 300px;
        }

        .sidebar-header {
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 25px;
        }

        .sidebar-title {
            color: var(--light-color);
            font-size: 1.6rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            animation: fadeInDown 0.8s ease-in;
            letter-spacing: 0.5px;
        }

        .sidebar-title i {
            margin-right: 12px;
            color: var(--accent-color);
            font-size: 1.8rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 12px;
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
            min-height: 100vh;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease;
        }

        .dashboard-header h1 {
            font-size: 2.8rem;
            margin-bottom: 15px;
            color: var(--light-color);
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
            .sidebar {
                width: 80px;
            }

            .sidebar:hover {
                width: 280px;
            }

            .nav-item span {
                opacity: 0;
                display: none;
            }

            .sidebar:hover .nav-item span {
                opacity: 1;
                display: inline;
            }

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
    <div class="dashboard-container">
        <!-- Sidebar -->
<!-- Inside patient/dashboard.php sidebar -->

<div class="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">
                    <i class="fas fa-user-md"></i> Patient Portal
                </h2>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="../orders.php" class="nav-item">
            <i class="fas fa-shopping-bag"></i>
            <span>My Orders</span>
        </a>
        
        <a href="../cart.php" class="nav-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Shopping Cart</span>
        </a>
                <a href="profile.php" class="nav-item">
                    <i class="fas fa-user-circle"></i>
                    <span>My Profile</span>
                </a>
                
                <a href="../auth/logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Your Profile</h3>
                            <?php if (isset($message)): ?>
                                <div class="alert <?php echo $alert_class; ?> text-center" role="alert">
                                    <?php echo $message; ?>
                                </div>
                            <?php endif; ?>
                            <form method="POST" action="" class="profile-form">
                                <div class="form-floating mb-4">
                                    <input type="text" name="name" id="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($patient_profile['name']); ?>" 
                                           placeholder="Name" required>
                                    <label for="name">Name</label>
                                    <div class="form-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                </div>
                                
                                <div class="form-floating mb-4">
                                    <input type="email" name="email" id="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($patient_profile['email']); ?>" 
                                           placeholder="Email" required>
                                    <label for="email">Email</label>
                                    <div class="form-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                </div>
                                
                                <div class="form-floating mb-4">
                                    <input type="text" name="phone" id="phone" class="form-control" 
                                           value="<?php echo htmlspecialchars($patient_profile['phone']); ?>" 
                                           placeholder="Phone" required>
                                    <label for="phone">Phone</label>
                                    <div class="form-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                </div>
                                
                                <div class="form-floating mb-4">
                                    <textarea name="medical_history" id="medical_history" class="form-control" 
                                              placeholder="Medical History" style="height: 120px"><?php echo htmlspecialchars($patient_profile['medical_history'] ?? ''); ?></textarea>
                                    <label for="medical_history">Medical History</label>
                                    <div class="form-icon">
                                        <i class="fas fa-file-medical"></i>
                                    </div>
                                </div>
                                
                                <div class="form-floating mb-4">
                                    <input type="text" name="insurance_details" id="insurance_details" class="form-control" 
                                           value="<?php echo htmlspecialchars($patient_profile['insurance_details'] ?? ''); ?>" 
                                           placeholder="Insurance Details">
                                    <label for="insurance_details">Insurance Details</label>
                                    <div class="form-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" name="update_profile" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save me-2"></i> Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php require_once '../includes/footer.php'; ?>
</body>
</html> 