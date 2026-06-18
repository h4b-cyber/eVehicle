<?php
/**
 * Edit Client Page
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$page_title = 'Edit Client - Magerwa Vehicle Tracking';
$errors = [];
$success = '';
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
} catch (Exception $e) {
    $errors[] = 'Error loading client: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        $names = trim($_POST['names'] ?? '');
        $national_id = trim($_POST['national_id'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Validation
        if (empty($names)) $errors[] = 'Full names are required.';
        if (empty($national_id)) $errors[] = 'National ID is required.';
        if (empty($telephone)) $errors[] = 'Telephone is required.';
        if (empty($address)) $errors[] = 'Address is required.';

        if (empty($errors)) {
            try {
                // Check if national ID is unique (excluding current client)
                $stmt = $pdo->prepare('SELECT id FROM clients WHERE national_id = ? AND id != ?');
                $stmt->execute([$national_id, $client_id]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'National ID already exists.';
                } else {
                    $stmt = $pdo->prepare('
                        UPDATE clients SET names = ?, national_id = ?, telephone = ?, address = ?
                        WHERE id = ?
                    ');
                    $stmt->execute([$names, $national_id, $telephone, $address, $client_id]);
                    $success = 'Client updated successfully.';
                    
                    // Reload client
                    $stmt = $pdo->prepare('SELECT * FROM clients WHERE id = ?');
                    $stmt->execute([$client_id]);
                    $client = $stmt->fetch();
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
                    <i class="fas fa-edit"></i> Edit Client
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
                            <label for="names" class="form-label">Full Names *</label>
                            <input type="text" class="form-control" id="names" name="names" required value="<?php echo escape($client['names'] ?? $_POST['names'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="national_id" class="form-label">National ID *</label>
                            <input type="text" class="form-control" id="national_id" name="national_id" required value="<?php echo escape($client['national_id'] ?? $_POST['national_id'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="telephone" class="form-label">Telephone *</label>
                            <input type="tel" class="form-control" id="telephone" name="telephone" required value="<?php echo escape($client['telephone'] ?? $_POST['telephone'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address *</label>
                            <textarea class="form-control" id="address" name="address" rows="4" required><?php echo escape($client['address'] ?? $_POST['address'] ?? ''); ?></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Client
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
</div>
