<?php
/**
 * Vehicle Assignments List Page
 */

require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$page_title = 'Vehicle Assignments - Magerwa Vehicle Tracking';
$error = '';
$success = '';

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    if ($_GET['delete'] === 'true') {
        try {
            $stmt = $pdo->prepare('DELETE FROM vehicle_assignments WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $success = 'Assignment deleted successfully.';
        } catch (Exception $e) {
            $error = 'Error deleting assignment: ' . $e->getMessage();
        }
    }
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_query = '';
$search_params = [];

if (!empty($search)) {
    $search_query = ' WHERE c.names LIKE ? OR va.plate_number LIKE ? OR v.model_name LIKE ?';
    $search_param = '%' . likeEscape($search) . '%';
    $search_params = [$search_param, $search_param, $search_param];
}

try {
    // Get total count
    if (!empty($search)) {
        $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM vehicle_assignments va INNER JOIN clients c ON va.client_id = c.id INNER JOIN vehicles v ON va.vehicle_id = v.id WHERE c.names LIKE ? OR va.plate_number LIKE ? OR v.model_name LIKE ?');
        $stmt->execute($search_params);
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM vehicle_assignments va INNER JOIN clients c ON va.client_id = c.id INNER JOIN vehicles v ON va.vehicle_id = v.id');
        $stmt->execute([]);
    }
    $total_records = $stmt->fetch()['total'];
    $total_pages = ceil($total_records / $per_page);

    // Get assignments
    if (!empty($search)) {
        $stmt = $pdo->prepare('SELECT va.id, va.plate_number, va.assigned_at, c.names as client_name, v.model_name, v.chassis_number FROM vehicle_assignments va INNER JOIN clients c ON va.client_id = c.id INNER JOIN vehicles v ON va.vehicle_id = v.id WHERE c.names LIKE ? OR va.plate_number LIKE ? OR v.model_name LIKE ? ORDER BY va.assigned_at DESC LIMIT ? OFFSET ?');
        $stmt->execute(array_merge($search_params, [$per_page, $offset]));
    } else {
        $stmt = $pdo->prepare('SELECT va.id, va.plate_number, va.assigned_at, c.names as client_name, v.model_name, v.chassis_number FROM vehicle_assignments va INNER JOIN clients c ON va.client_id = c.id INNER JOIN vehicles v ON va.vehicle_id = v.id ORDER BY va.assigned_at DESC LIMIT ? OFFSET ?');
        $stmt->execute([$per_page, $offset]);
    }
    $assignments = $stmt->fetchAll();
} catch (Exception $e) {
    $error = 'Error loading assignments: ' . $e->getMessage();
    $assignments = [];
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="main-container">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="content-wrapper">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-link"></i> Vehicle Assignments
                </h1>
                <a href="create.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Assignment
                </a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo escape($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo escape($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Search Bar -->
            <div class="search-bar">
                <form method="GET" class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Search by client, plate number, or vehicle..." value="<?php echo escape($search); ?>">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Assignments Table -->
            <div class="table-responsive">
                <?php if (count($assignments) > 0): ?>
                    <table class="table" id="assignmentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Plate Number</th>
                                <th>Client</th>
                                <th>Vehicle Model</th>
                                <th>Chassis Number</th>
                                <th>Assigned Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($assignments as $assignment): ?>
                                <tr>
                                    <td><?php echo $assignment['id']; ?></td>
                                    <td><span class="badge bg-primary"><?php echo escape($assignment['plate_number']); ?></span></td>
                                    <td><?php echo escape($assignment['client_name']); ?></td>
                                    <td><?php echo escape($assignment['model_name']); ?></td>
                                    <td><?php echo escape($assignment['chassis_number']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($assignment['assigned_at'])); ?></td>
                                    <td>
                                        <a href="index.php?delete=true&id=<?php echo $assignment['id']; ?>" class="btn btn-sm btn-danger btn-action" title="Remove" onclick="return confirmDelete('Are you sure you want to remove this assignment?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="text-muted mt-3">No assignments found. <?php echo !empty($search) ? 'Try a different search.' : '<a href="create.php">Create your first assignment</a>'; ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">First</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Previous</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Next</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Last</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

            <div class="text-center text-muted mt-3">
                <small>Showing <?php echo ($offset + 1); ?> to <?php echo min($offset + $per_page, $total_records); ?> of <?php echo $total_records; ?> assignments</small>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</div>
