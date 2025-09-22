<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

// Check if password_resets table exists, create it if not
$check_table = $conn->query("SHOW TABLES LIKE 'password_resets'");
if ($check_table->num_rows == 0) {
    // Table doesn't exist, create it
    $create_table = "CREATE TABLE `password_resets` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `token` varchar(255) NOT NULL,
        `expires_at` datetime NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        KEY `user_id` (`user_id`),
        CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    $conn->query($create_table);
}

$error = null;
$success = null;
$valid_token = false;
$token = null;

// Check if token is provided
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    
    // Verify token
    $query = "SELECT pr.*, u.name FROM password_resets pr 
              JOIN users u ON pr.user_id = u.id 
              WHERE pr.token = '$token' AND pr.expires_at > NOW()";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows == 1) {
        $valid_token = true;
    } else {
        // Check if token exists but is expired
        $expired_check = "SELECT pr.*, u.name FROM password_resets pr 
                          JOIN users u ON pr.user_id = u.id 
                          WHERE pr.token = '$token'";
        $expired_result = $conn->query($expired_check);
        
        if ($expired_result && $expired_result->num_rows == 1) {
            $error = "This reset link has expired. Please request a new password reset link.";
        } else {
            $error = "Invalid reset link. Please request a new password reset link.";
        }
    }
} else {
    $error = "Reset token is missing. Please use the complete reset link.";
}

// Store email for easier reset if needed
if (isset($_GET['email'])) {
    $stored_email = htmlspecialchars($_GET['email']);
} else {
    $stored_email = '';
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && $valid_token) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate password
    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Get user ID from token
        $query = "SELECT user_id FROM password_resets WHERE token = '$token'";
        $result = $conn->query($query);
        
        if ($result && $result->num_rows == 1) {
            $reset = $result->fetch_assoc();
            $user_id = $reset['user_id'];
            
            // Update password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
            
            if ($conn->query($update_query)) {
                // Delete used token
                $delete_query = "DELETE FROM password_resets WHERE token = '$token'";
                $conn->query($delete_query);
                
                $success = "Your password has been reset successfully. You can now login with your new password.";
            } else {
                $error = "An error occurred while updating your password. Please try again.";
                error_log("Error updating password: " . $conn->error);
            }
        } else {
            $error = "Token validation failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - EyeCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #0ea5e9;
            --dark: #1e293b;
            --light: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        .reset-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            min-height: 100vh;
        }

        .reset-image {
            background: url('../assets/images/medical-bg.jpg') center/cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .reset-image::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, rgba(79, 70, 229, 0.9), rgba(14, 165, 233, 0.9));
        }

        .image-content {
            position: relative;
            z-index: 1;
            max-width: 600px;
        }

        .image-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .image-content p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .reset-form {
            background: var(--light);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 2.5rem;
        }

        .form-header h2 {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #64748b;
            line-height: 1.5;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-weight: 500;
        }

        .input-field {
            position: relative;
        }

        .input-field input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .input-field i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .input-field input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: #64748b;
        }

        .submit-button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        .submit-button:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert i {
            font-size: 1.2rem;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .alert-info {
            background-color: #eff6ff;
            color: #1e40af;
            border: 1px solid #dbeafe;
        }

        .login-link {
            text-align: center;
            color: #64748b;
            margin-top: 1rem;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .expired-token-actions {
            text-align: center;
            margin-top: 1.5rem;
            padding: 1.5rem;
            background-color: #f8fafc;
            border-radius: 0.5rem;
            border: 1px dashed #cbd5e1;
        }
        
        .expired-token-actions p {
            margin-bottom: 1rem;
            color: #64748b;
        }
        
        .quick-reset-form {
            margin-top: 1rem;
        }
        
        .reset-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .reset-button:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        @media (max-width: 1024px) {
            .reset-container {
                grid-template-columns: 1fr;
            }

            .reset-image {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .reset-form {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-image">
            <div class="image-content">
                <h1>Create New Password</h1>
                <p>Set your new password to regain access to your EyeCare account</p>
            </div>
        </div>
        
        <div class="reset-form">
            <div class="form-header">
                <h2>Reset Password</h2>
                <p>Create a new password for your account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
                <div class="login-link">
                    <a href="login.php">
                        <i class="fas fa-sign-in-alt"></i>
                        Proceed to login
                    </a>
                </div>
            <?php elseif ($valid_token): ?>
                <form method="POST" action="">
                    <div class="input-group">
                        <label for="password">New Password</label>
                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Enter new password" required>
                        </div>
                        <div class="password-strength">
                            Password must be at least 6 characters long
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="confirm_password">Confirm Password</label>
                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                        </div>
                    </div>

                    <button type="submit" class="submit-button">
                        <span>Reset Password</span>
                        <i class="fas fa-key"></i>
                    </button>
                </form>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <p>Your reset link is no longer valid. This happens for security reasons.</p>
                </div>
                
                <div class="expired-token-actions">
                    <p>You can easily request a new password reset link:</p>
                    <?php if (!empty($stored_email)): ?>
                        <form action="forgot-password.php" method="POST" class="quick-reset-form">
                            <input type="hidden" name="email" value="<?php echo $stored_email; ?>">
                            <button type="submit" class="submit-button">
                                <span>Send New Reset Link</span>
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="forgot-password.php" class="reset-button">
                            <span>Request New Reset Link</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Password strength validation
        const passwordInput = document.getElementById('password');
        const passwordStrength = document.querySelector('.password-strength');
        
        if (passwordInput && passwordStrength) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = '';
                
                if (password.length < 6) {
                    strength = 'Weak: Password must be at least 6 characters long';
                    passwordStrength.style.color = '#b91c1c';
                } else if (password.length < 10) {
                    strength = 'Medium: Consider using a longer password';
                    passwordStrength.style.color = '#b45309';
                } else {
                    strength = 'Strong password';
                    passwordStrength.style.color = '#15803d';
                }
                
                passwordStrength.textContent = strength;
            });
        }
    </script>
</body>
</html> 