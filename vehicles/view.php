<?php
/**
 * View Vehicle Details Page
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$page_title = 'View Vehicle - Magerwa Vehicle Tracking';
$error = '';
$vehicle = null;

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
    $error = 'Error loading vehicle: ' . $e->getMessage();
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
                    <i class="fas fa-car"></i> Vehicle Details
                </h1>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo escape($error); ?>
                </div>
            <?php endif; ?>

            <!-- Vehicle Details Card -->
            <div class="card" style="max-width: 600px;">
                <div class="card-header">
                    <h5 class="mb-0"><?php echo escape($vehicle['model_name']); ?></h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Chassis Number:</div>
                        <div class="col-sm-8"><?php echo escape($vehicle['chassis_number']); ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Manufacturer:</div>
                        <div class="col-sm-8"><?php echo escape($vehicle['manufacturer_company']); ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Manufacture Year:</div>
                        <div class="col-sm-8"><?php echo $vehicle['manufacture_year']; ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Price:</div>
                        <div class="col-sm-8">$<?php echo number_format($vehicle['price'], 2); ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Registered Date:</div>
                        <div class="col-sm-8"><?php echo date('M d, Y H:i', strtotime($vehicle['created_at'])); ?></div>
                    </div>

                    <hr>

                    <div class="d-grid gap-2 d-sm-flex">
                        <a href="edit.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="index.php?delete=true&id=<?php echo $vehicle['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Are you sure you want to delete this vehicle?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
</div>
