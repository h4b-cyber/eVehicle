<?php
/**
 * Dashboard Page
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$page_title = 'Dashboard - Magerwa Vehicle Tracking';

try {
    // Get statistics
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM clients');
    $stmt->execute();
    $total_clients = $stmt->fetch()['total'];

    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM vehicles');
    $stmt->execute();
    $total_vehicles = $stmt->fetch()['total'];

    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM vehicle_assignments');
    $stmt->execute();
    $total_assignments = $stmt->fetch()['total'];

    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM admins');
    $stmt->execute();
    $total_admins = $stmt->fetch()['total'];

    // Get recent clients
    $stmt = $pdo->prepare('SELECT id, names, national_id, created_at FROM clients ORDER BY created_at DESC LIMIT 5');
    $stmt->execute();
    $recent_clients = $stmt->fetchAll();

    // Get recent vehicles
    $stmt = $pdo->prepare('SELECT id, model_name, chassis_number, created_at FROM vehicles ORDER BY created_at DESC LIMIT 5');
    $stmt->execute();
    $recent_vehicles = $stmt->fetchAll();

} catch (Exception $e) {
    $error = 'Error loading dashboard: ' . $e->getMessage();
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
                    <i class="fas fa-chart-line"></i> Dashboard
                </h1>
                <div>
                    <small class="text-muted">Welcome, <?php echo escape($_SESSION['admin_name']); ?>!</small>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo escape($error); ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="stats-card primary">
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-number"><?php echo $total_clients; ?></div>
                        <div class="stats-label">Total Clients</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="stats-card success">
                        <div class="stats-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="stats-number"><?php echo $total_vehicles; ?></div>
                        <div class="stats-label">Total Vehicles</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="stats-card warning">
                        <div class="stats-icon">
                            <i class="fas fa-link"></i>
                        </div>
                        <div class="stats-number"><?php echo $total_assignments; ?></div>
                        <div class="stats-label">Assigned Vehicles</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="stats-card danger">
                        <div class="stats-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="stats-number"><?php echo $total_admins; ?></div>
                        <div class="stats-label">Administrators</div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="row mt-4">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-gradient">
                            <h5 class="mb-0">
                                <i class="fas fa-users"></i> Recent Clients
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (count($recent_clients) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>National ID</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_clients as $client): ?>
                                                <tr>
                                                    <td><?php echo escape($client['names']); ?></td>
                                                    <td><?php echo escape($client['national_id']); ?></td>
                                                    <td><?php echo date('M d, Y', strtotime($client['created_at'])); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center text-muted py-4">
                                    <p>No recent clients</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-gradient">
                            <h5 class="mb-0">
                                <i class="fas fa-car"></i> Recent Vehicles
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (count($recent_vehicles) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Model</th>
                                                <th>Chassis Number</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_vehicles as $vehicle): ?>
                                                <tr>
                                                    <td><?php echo escape($vehicle['model_name']); ?></td>
                                                    <td><?php echo escape($vehicle['chassis_number']); ?></td>
                                                    <td><?php echo date('M d, Y', strtotime($vehicle['created_at'])); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center text-muted py-4">
                                    <p>No recent vehicles</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt"></i> Quick Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            <a href="/clients/create.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add Client
                            </a>
                            <a href="/vehicles/create.php" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Add Vehicle
                            </a>
                            <a href="/assignments/create.php" class="btn btn-info btn-sm">
                                <i class="fas fa-plus"></i> Assign Vehicle
                            </a>
                            <a href="/records/index.php" class="btn btn-secondary btn-sm">
                                <i class="fas fa-list"></i> View Records
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
</div>
