<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/header.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Check if email already exists
    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($check_email);
    
    if ($result->num_rows > 0) {
        $error = "Email already exists!";
    } else {
        $sql = "INSERT INTO users (name, email, phone, password, role) 
                VALUES ('$name', '$email', '$phone', '$password', '$role')";
        
        if ($conn->query($sql)) {
            $_SESSION['success'] = "Registration successful! Please login.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<style>
    .register-container {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .register-image {
        background: linear-gradient(rgba(42, 46, 126, 0.8), rgba(0, 196, 204, 0.8)),
                    url('../assets/images/medical-bg.jpg');
        background-size: cover;
        background-position: center;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .register-image::before {
        content: '';
        position: absolute;
        width: 200%;
        height: 200%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(45deg);
        top: -50%;
        left: -50%;
        animation: shine 8s linear infinite;
    }

    @keyframes shine {
        from { transform: rotate(45deg) translateY(0); }
        to { transform: rotate(45deg) translateY(100%); }
    }

    .image-content {
        position: relative;
        z-index: 2;
    }

    .image-content h1 {
        font-size: 3rem;
        margin-bottom: 1.5rem;
        font-weight: 800;
    }

    .image-content p {
        font-size: 1.2rem;
        line-height: 1.8;
        opacity: 0.9;
    }

    .register-form-container {
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #f8fafc;
    }

    .form-header {
        margin-bottom: 3rem;
        text-align: center;
    }

    .form-header h2 {
        color: #2a2e7e;
        font-size: 2.2rem;
        margin-bottom: 1rem;
    }

    .form-header p {
        color: #64748b;
    }

    .form-steps {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
        gap: 1rem;
    }

    .step {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-weight: 600;
        position: relative;
    }

    .step.active {
        background: #2a2e7e;
        color: white;
    }

    .step::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 2px;
        background: #e2e8f0;
        right: -100%;
        top: 50%;
    }

    .step:last-child::after {
        display: none;
    }

    .input-group {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.75rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
    }

    .input-group:focus-within {
        border-color: #2a2e7e;
        box-shadow: 0 0 0 3px rgba(42, 46, 126, 0.1);
    }

    .input-group i {
        color: #2a2e7e;
        font-size: 1.2rem;
    }

    .input-group input,
    .input-group select {
        flex: 1;
        border: none;
        outline: none;
        font-size: 1rem;
        color: #1e293b;
    }

    .input-group select {
        background: transparent;
        padding-right: 2rem;
    }

    .auth-button {
        background: #2a2e7e;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1rem;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .auth-button:hover {
        background: #00c4cc;
        transform: translateY(-2px);
    }

    .auth-footer {
        text-align: center;
        margin-top: 2rem;
        color: #64748b;
    }

    .login-link {
        color: #2a2e7e;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .login-link:hover {
        color: #00c4cc;
    }

    @media (max-width: 1024px) {
        .register-container {
            grid-template-columns: 1fr;
        }

        .register-image {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .register-form-container {
            padding: 2rem 1rem;
        }

        .form-header h2 {
            font-size: 1.8rem;
        }
    }
</style>

<div class="register-container">
    <div class="register-image">
        <div class="image-content">
            <h1>Join Eyecare Today</h1>
            <p>Silent Thief of sight
            </p>
        </div>
    </div>

    <div class="register-form-container">
        <div class="form-header">
            <h2>Create Your Account</h2>
            <p>Fill in your details to get started</p>
        </div>

        <div class="form-steps">
            <div class="step active">1</div>
            <div class="step">2</div>
            <div class="step">3</div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="auth-form">
            <div class="form-group">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="Full Name" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-group">
                    <i class="fas fa-phone"></i>
                    <input type="tel" name="phone" placeholder="Phone Number" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-group">
                    <i class="fas fa-user-tag"></i>
                    <select name="role" required>
                        <!-- <option value="" disabled selected>Select Role</option> -->
                        <option value="patient">Patient</option>
                        <!-- <option value="doctor">Doctor</option> -->
                    </select>
                </div>
            </div>

            <button type="submit" class="auth-button">
                <span>Create Account</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div class="auth-footer">
            <p>Already have an account?</p>
            <a href="login.php" class="login-link">
                Sign in to your account
                <i class="fas fa-sign-in-alt"></i>
            </a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>