<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

// Process login logic here
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['name'];

            // Check if there's a pending cart or buy action
            if (isset($_SESSION['pending_action'])) {
                $pending_action = $_SESSION['pending_action'];
                unset($_SESSION['pending_action']); // Clear the pending action

                if ($pending_action['type'] === 'add_to_cart') {
                    $product_id = $pending_action['product_id'];
                    // Redirect back to the product page
                    header("Location: ../products.php?add_to_cart=$product_id");
                    exit();
                } elseif ($pending_action['type'] === 'buy_now') {
                    $product_id = $pending_action['product_id'];
                    // Redirect back to the product page with a buy parameter
                    header("Location: ../products.php?buy_now=$product_id");
                    exit();
                }
            }

            // Handle normal login redirections based on role
            switch($user['role']) {
                case 'admin':
                    header("Location: ../admin/dashboard.php");
                    break;
                case 'doctor':
                    header("Location: ../doctor/doctor_dashboard.php");
                    break;
                case 'patient':
                    header("Location: ../patient/dashboard.php");
                    break;
            }
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EyeCare</title>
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

        .login-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            min-height: 100vh;
        }

        .login-image {
            background: url('../assets/images/medical-bg.jpg') center/cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .login-image::before {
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
            font-size: 3.5rem;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .image-content p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .login-form {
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

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
        }

        .forgot-password {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .login-button {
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
        }

        .login-button:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 2rem 0;
            color: #64748b;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .social-login {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .social-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-button:hover {
            background: #f1f5f9;
        }

        .register-prompt {
            text-align: center;
            color: #64748b;
        }

        .register-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        @media (max-width: 1024px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-image {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .login-form {
                padding: 2rem;
            }

            .social-login {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-image">
            <div class="image-content">
                <h1>Welcome to EyeCare</h1>
                <p>Your trusted eyecare partner. Access quality product with just a few clicks.</p>
            </div>
        </div>
        
        <div class="login-form">
            <div class="form-header">
                <h2>Welcome back</h2>
                <p>Please enter your credentials to access your account</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label for="email">Email address</label>
                    <div class="input-field">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" class="login-button">Sign in to your account</button>

               

                <p class="register-prompt">
                    Don't have an account? 
                    <a href="register.php" class="register-link">Create an account</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>