<?php
/**
 * Create Vehicle Assignment Page
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$page_title = 'Create Assignment - Magerwa Vehicle Tracking';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        $client_id = intval($_POST['client_id'] ?? 0);
        $vehicle_id = intval($_POST['vehicle_id'] ?? 0);
        $plate_number = trim($_POST['plate_number'] ?? '');

        // Validation
        if ($client_id <= 0) $errors[] = 'Client is required.';
        if ($vehicle_id <= 0) $errors[] = 'Vehicle is required.';
        if (empty($plate_number)) $errors[] = 'Plate number is required.';

        if (empty($errors)) {
            try {
                // Check if plate number exists
                $stmt = $pdo->prepare('SELECT id FROM vehicle_assignments WHERE plate_number = ?');
                $stmt->execute([$plate_number]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'Plate number already exists.';
                } else {
                    // Check if vehicle is already assigned
                    $stmt = $pdo->prepare('SELECT id FROM vehicle_assignments WHERE vehicle_id = ?');
                    $stmt->execute([$vehicle_id]);
                    if ($stmt->rowCount() > 0) {
                        $errors[] = 'This vehicle is already assigned.';
                    } else {
                        $stmt = $pdo->prepare('
                            INSERT INTO vehicle_assignments (client_id, vehicle_id, plate_number)
                            VALUES (?, ?, ?)
                        ');
                        $stmt->execute([$client_id, $vehicle_id, $plate_number]);
                        $success = 'Assignment created successfully.';
                        
                        // Clear form
                        $_POST = [];
                    }
                }
            } catch (Exception $e) {
                $errors[] = 'Error: ' . $e->getMessage();
            }
        }
    }
}

// Get clients and vehicles for dropdowns
try {
    $stmt = $pdo->prepare('SELECT id, names FROM clients ORDER BY names');
    $stmt->execute();
    $clients = $stmt->fetchAll();

    $stmt = $pdo->prepare('SELECT v.id, v.model_name, v.chassis_number FROM vehicles v WHERE id NOT IN (SELECT vehicle_id FROM vehicle_assignments) ORDER BY v.model_name');
    $stmt->execute();
    $available_vehicles = $stmt->fetchAll();
} catch (Exception $e) {
    $errors[] = 'Error loading data: ' . $e->getMessage();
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
                    <i class="fas fa-plus"></i> New Assignment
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
                    <?php echo escape($success); ?> <a href="index.php">View all assignments</a>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="card" style="max-width: 600px;">
                <div class="card-body">
                    <form method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo escape($_SESSION['csrf_token']); ?>">
                        
                        <div class="mb-3">
                            <label for="client_id" class="form-label">Client *</label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">Select a client...</option>
                                <?php foreach ($clients as $client): ?>
                                    <option value="<?php echo $client['id']; ?>" <?php echo (isset($_POST['client_id']) && $_POST['client_id'] == $client['id']) ? 'selected' : ''; ?>>
                                        <?php echo escape($client['names']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="vehicle_id" class="form-label">Vehicle *</label>
                            <select class="form-select" id="vehicle_id" name="vehicle_id" required>
                                <option value="">Select a vehicle...</option>
                                <?php foreach ($available_vehicles as $vehicle): ?>
                                    <option value="<?php echo $vehicle['id']; ?>" <?php echo (isset($_POST['vehicle_id']) && $_POST['vehicle_id'] == $vehicle['id']) ? 'selected' : ''; ?>>
                                        <?php echo escape($vehicle['model_name']) . ' (' . escape($vehicle['chassis_number']) . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="plate_number" class="form-label">Plate Number *</label>
                            <input type="text" class="form-control" id="plate_number" name="plate_number" placeholder="e.g., RAB-123A" required value="<?php echo escape($_POST['plate_number'] ?? ''); ?>">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Create Assignment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
</div>
