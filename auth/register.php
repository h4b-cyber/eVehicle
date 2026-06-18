<?php
/**
 * Admin Registration Page
 */

session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: /dashboard/dashboard.php');
    exit();
}

require_once dirname(__DIR__) . '/config/database.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Token Validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        // Get form data
        $names = trim($_POST['names'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $national_id = trim($_POST['national_id'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validation
        if (empty($names)) {
            $errors[] = 'Full names are required.';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required.';
        }
        if (empty($phone)) {
            $errors[] = 'Phone number is required.';
        }
        if (empty($national_id)) {
            $errors[] = 'National ID is required.';
        }
        if (empty($password) || strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            try {
                // Check if email exists
                $stmt = $pdo->prepare('SELECT id FROM admins WHERE email = ?');
                $stmt->execute([$email]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'Email already registered.';
                }

                // Check if national ID exists
                $stmt = $pdo->prepare('SELECT id FROM admins WHERE national_id = ?');
                $stmt->execute([$national_id]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'National ID already registered.';
                }

                if (empty($errors)) {
                    // Hash password and insert
                    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                    
                    $stmt = $pdo->prepare('
                        INSERT INTO admins (names, email, phone, national_id, password)
                        VALUES (?, ?, ?, ?, ?)
                    ');
                    
                    $stmt->execute([$names, $email, $phone, $national_id, $hashed_password]);
                    
                    $success = 'Registration successful! You can now <a href="login.php">login here</a>.';
                }
            } catch (Exception $e) {
                $errors[] = 'Registration error: ' . $e->getMessage();
            }
        }
    }
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - Magerwa Vehicle Tracking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-container {
            width: 100%;
            max-width: 500px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        .card-body {
            padding: 40px;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .auth-header h2 {
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .auth-header p {
            color: #666;
            margin: 0;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #e0e0e0;
            margin-bottom: 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            margin-top: 10px;
        }
        .btn-register:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="card">
            <div class="card-body">
                <div class="auth-header">
                    <h2>Register Admin</h2>
                    <p>Magerwa Vehicle Tracking System</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Errors:</strong>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo escape($_SESSION['csrf_token']); ?>">
                    
                    <div class="mb-3">
                        <input type="text" class="form-control" name="names" placeholder="Full Names" required value="<?php echo escape($_POST['names'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Email Address" required value="<?php echo escape($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required value="<?php echo escape($_POST['phone'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <input type="text" class="form-control" name="national_id" placeholder="National ID" required value="<?php echo escape($_POST['national_id'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <input type="password" class="form-control" name="password" placeholder="Password (min 8 characters)" required>
                    </div>

                    <div class="mb-3">
                        <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-register">Register</button>
                </form>

                <div class="login-link">
                    Already have an account? <a href="login.php">Login here</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
