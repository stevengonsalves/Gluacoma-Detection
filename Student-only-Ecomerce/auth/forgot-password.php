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

// Check for prefilled email
$prefilled_email = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $prefilled_email = htmlspecialchars($_POST['email']);
} elseif (isset($_GET['email'])) {
    $prefilled_email = htmlspecialchars($_GET['email']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Check if email exists
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($query);
    
    if ($result->num_rows == 1) {
        // Generate a unique token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours')); // Extended to 24 hours
        
        // Store token in database
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        $user_name = $user['name'];
        
        // Delete any existing token for this user
        $delete_query = "DELETE FROM password_resets WHERE user_id = '$user_id'";
        $conn->query($delete_query);
        
        // Insert new token
        $insert_query = "INSERT INTO password_resets (user_id, token, expires_at) 
                          VALUES ('$user_id', '$token', '$expires')";
        
        if ($conn->query($insert_query)) {
            // Create reset link with email included
            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset-password.php?token=$token&email=" . urlencode($email);
            
            // Include email helper
            require_once '../includes/email_helper.php';
            
            // Email subject
            $subject = "EyeCare - Reset Your Password";
            
            // Email body
            $message = "
            <html>
            <head>
                <title>Reset Your Password</title>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #4f46e5; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; border: 1px solid #ddd; }
                    .button { display: inline-block; background-color: #4f46e5; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; margin-top: 20px; }
                    .footer { margin-top: 20px; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>EyeCare Password Reset</h1>
                    </div>
                    <div class='content'>
                        <p>Hello $user_name,</p>
                        <p>We received a request to reset your password. Click the button below to create a new password:</p>
                        <p><a href='$reset_link' class='button'>Reset Password</a></p>
                        <p>If you did not request a password reset, please ignore this email or contact support if you have concerns.</p>
                        <p>This link will expire in 24 hours.</p>
                        <p>If the button doesn't work, copy and paste this URL into your browser:</p>
                        <p>$reset_link</p>
                    </div>
                    <div class='footer'>
                        <p>This email was sent from EyeCare. Please do not reply to this email.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            // Send email using helper function
            list($mail_sent, $mail_error) = send_email($email, $subject, $message, $user_name);
            
            if ($mail_sent) {
                $success = "A password reset link has been sent to your email address. Please check your inbox.";
            } else {
                // For development environments only
                if ($_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1') {
                    $success = "A password reset link has been created:<br>";
                    $success .= "<a href='$reset_link'>$reset_link</a>";
                } else {
                    $success = "A password reset link has been sent to your email address. Please check your inbox.";
                    error_log("Failed to send password reset email to: $email - $mail_error");
                }
            }
        } else {
            $error = "An error occurred while processing your request. Please try again.";
            error_log("Error creating reset token: " . $conn->error);
        }
    } else {
        $error = "No account found with that email address.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - EyeCare</title>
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

        .forgot-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            min-height: 100vh;
        }

        .forgot-image {
            background: url('../assets/images/medical-bg.jpg') center/cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .forgot-image::before {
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

        .forgot-form {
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

        .back-link {
            text-align: center;
            color: #64748b;
            margin-top: 1rem;
        }

        .back-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 1024px) {
            .forgot-container {
                grid-template-columns: 1fr;
            }

            .forgot-image {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .forgot-form {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <div class="forgot-image">
            <div class="image-content">
                <h1>Recover Your Account</h1>
                <p>We'll help you reset your password and get back to your account</p>
            </div>
        </div>
        
        <div class="forgot-form">
            <div class="form-header">
                <h2>Forgot Password</h2>
                <p>Enter your email address and we'll send you a link to reset your password</p>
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
            <?php else: ?>
                <form method="POST" action="">
                    <div class="input-group">
                        <label for="email">Email address</label>
                        <div class="input-field">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo $prefilled_email; ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="submit-button">
                        <span>Send Reset Link</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            <?php endif; ?>

            <div class="back-link">
                <a href="login.php">
                    <i class="fas fa-arrow-left"></i>
                    Back to login
                </a>
            </div>
        </div>
    </div>
</body>
</html> 