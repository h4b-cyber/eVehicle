<?php
/**
 * Edit Vehicle Page
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$page_title = 'Edit Vehicle - Magerwa Vehicle Tracking';
$errors = [];
$success = '';
$vehicle = null;
$current_year = date('Y');

// Get vehicle
$vehicle_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($vehicle_id <= 0) {
    header('Location: index.php');
    exit();
}

try {
    $stmt = $pdo->prepare('SELECT * FROM vehicles WHERE id = ?');
    $stmt->execute([$vehicle_id]);
    $vehicle = $stmt->fetch();
    
    if (!$vehicle) {
        header('Location: index.php');
        exit();
    }
} catch (Exception $e) {
    $errors[] = 'Error loading vehicle: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        $chassis_number = trim($_POST['chassis_number'] ?? '');
        $manufacturer = trim($_POST['manufacturer_company'] ?? '');
        $year = intval($_POST['manufacture_year'] ?? 0);
        $price = floatval($_POST['price'] ?? 0);
        $model_name = trim($_POST['model_name'] ?? '');

        // Validation
        if (empty($chassis_number)) $errors[] = 'Chassis number is required.';
        if (empty($manufacturer)) $errors[] = 'Manufacturer company is required.';
        if ($year <= 1900 || $year > $current_year) $errors[] = 'Manufacture year must be between 1900 and ' . $current_year . '.';
        if ($price <= 0) $errors[] = 'Price must be a positive number.';
        if (empty($model_name)) $errors[] = 'Model name is required.';

        if (empty($errors)) {
            try {
                // Check if chassis number is unique (excluding current vehicle)
                $stmt = $pdo->prepare('SELECT id FROM vehicles WHERE chassis_number = ? AND id != ?');
                $stmt->execute([$chassis_number, $vehicle_id]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'Chassis number already exists.';
                } else {
                    $stmt = $pdo->prepare('
                        UPDATE vehicles SET chassis_number = ?, manufacturer_company = ?, manufacture_year = ?, price = ?, model_name = ?
                        WHERE id = ?
                    ');
                    $stmt->execute([$chassis_number, $manufacturer, $year, $price, $model_name, $vehicle_id]);
                    $success = 'Vehicle updated successfully.';
                    
                    // Reload vehicle
                    $stmt = $pdo->prepare('SELECT * FROM vehicles WHERE id = ?');
                    $stmt->execute([$vehicle_id]);
                    $vehicle = $stmt->fetch();
                }
            } catch (Exception $e) {
                $errors[] = 'Error: ' . $e->getMessage();
            }
        }
    }
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="main-container">
    <?php require_once dirname(__DIR__) . '/includes/navbar.php'; ?>
    
    <div class="content-wrapper">
        <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
        
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-edit"></i> Edit Vehicle
                </h1>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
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
                    <?php echo escape($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="card" style="max-width: 600px;">
                <div class="card-body">
                    <form method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo escape($_SESSION['csrf_token']); ?>">
                        
                        <div class="mb-3">
                            <label for="chassis_number" class="form-label">Chassis Number *</label>
                            <input type="text" class="form-control" id="chassis_number" name="chassis_number" required value="<?php echo escape($vehicle['chassis_number'] ?? $_POST['chassis_number'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="model_name" class="form-label">Model Name *</label>
                            <input type="text" class="form-control" id="model_name" name="model_name" required value="<?php echo escape($vehicle['model_name'] ?? $_POST['model_name'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="manufacturer_company" class="form-label">Manufacturer Company *</label>
                            <input type="text" class="form-control" id="manufacturer_company" name="manufacturer_company" required value="<?php echo escape($vehicle['manufacturer_company'] ?? $_POST['manufacturer_company'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="manufacture_year" class="form-label">Manufacture Year *</label>
                            <input type="number" class="form-control" id="manufacture_year" name="manufacture_year" min="1900" max="<?php echo $current_year; ?>" required value="<?php echo escape($vehicle['manufacture_year'] ?? $_POST['manufacture_year'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price ($) *</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required value="<?php echo escape($vehicle['price'] ?? $_POST['price'] ?? ''); ?>">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Vehicle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
</div>
