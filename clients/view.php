<?php
/**
 * View Client Details Page
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$page_title = 'View Client - Magerwa Vehicle Tracking';
$error = '';
$client = null;

// Get client
$client_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($client_id <= 0) {
    header('Location: index.php');
    exit();
}

try {
    $stmt = $pdo->prepare('SELECT * FROM clients WHERE id = ?');
    $stmt->execute([$client_id]);
    $client = $stmt->fetch();
    
    if (!$client) {
        header('Location: index.php');
        exit();
    }

    // Get assigned vehicles count
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM vehicle_assignments WHERE client_id = ?');
    $stmt->execute([$client_id]);
    $vehicle_count = $stmt->fetch()['total'];

} catch (Exception $e) {
    $error = 'Error loading client: ' . $e->getMessage();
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
                    <i class="fas fa-user"></i> Client Details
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

            <!-- Client Details Card -->
            <div class="card" style="max-width: 600px;">
                <div class="card-header">
                    <h5 class="mb-0"><?php echo escape($client['names']); ?></h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">National ID:</div>
                        <div class="col-sm-8"><?php echo escape($client['national_id']); ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Telephone:</div>
                        <div class="col-sm-8"><?php echo escape($client['telephone']); ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Address:</div>
                        <div class="col-sm-8"><?php echo escape($client['address']); ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Assigned Vehicles:</div>
                        <div class="col-sm-8"><?php echo $vehicle_count; ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Registered Date:</div>
                        <div class="col-sm-8"><?php echo date('M d, Y H:i', strtotime($client['created_at'])); ?></div>
                    </div>

                    <hr>

                    <div class="d-grid gap-2 d-sm-flex">
                        <a href="edit.php?id=<?php echo $client['id']; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="index.php?delete=true&id=<?php echo $client['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Are you sure you want to delete this client?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
</div>
