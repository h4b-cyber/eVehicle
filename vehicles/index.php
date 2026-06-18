<?php
/**
 * Vehicles List Page
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$page_title = 'Vehicles - Magerwa Vehicle Tracking';
$error = '';
$success = '';

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    if ($_GET['delete'] === 'true') {
        try {
            $stmt = $pdo->prepare('DELETE FROM vehicles WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $success = 'Vehicle deleted successfully.';
        } catch (Exception $e) {
            $error = 'Error deleting vehicle: ' . $e->getMessage();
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
    $search_query = ' WHERE model_name LIKE ? OR chassis_number LIKE ? OR manufacturer_company LIKE ?';
    $search_param = '%' . likeEscape($search) . '%';
    $search_params = [$search_param, $search_param, $search_param];
}

try {
    // Get total count
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM vehicles' . $search_query);
    $stmt->execute($search_params);
    $total_records = $stmt->fetch()['total'];
    $total_pages = ceil($total_records / $per_page);

    // Get vehicles
    $stmt = $pdo->prepare('SELECT * FROM vehicles' . $search_query . ' ORDER BY created_at DESC LIMIT ? OFFSET ?');
    $stmt->execute(array_merge($search_params, [$per_page, $offset]));
    $vehicles = $stmt->fetchAll();
} catch (Exception $e) {
    $error = 'Error loading vehicles: ' . $e->getMessage();
    $vehicles = [];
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
                    <i class="fas fa-car"></i> Vehicles Management
                </h1>
                <a href="create.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Vehicle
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
                    <input type="text" class="form-control" name="search" placeholder="Search by model, chassis number, or manufacturer..." value="<?php echo escape($search); ?>">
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

            <!-- Vehicles Table -->
            <div class="table-responsive">
                <?php if (count($vehicles) > 0): ?>
                    <table class="table" id="vehiclesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Model Name</th>
                                <th>Manufacturer</th>
                                <th>Chassis Number</th>
                                <th>Year</th>
                                <th>Price</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vehicles as $vehicle): ?>
                                <tr>
                                    <td><?php echo $vehicle['id']; ?></td>
                                    <td><?php echo escape($vehicle['model_name']); ?></td>
                                    <td><?php echo escape($vehicle['manufacturer_company']); ?></td>
                                    <td><?php echo escape($vehicle['chassis_number']); ?></td>
                                    <td><?php echo $vehicle['manufacture_year']; ?></td>
                                    <td>$<?php echo number_format($vehicle['price'], 2); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($vehicle['created_at'])); ?></td>
                                    <td>
                                        <a href="view.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-sm btn-info btn-action" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-sm btn-warning btn-action" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="index.php?delete=true&id=<?php echo $vehicle['id']; ?>" class="btn btn-sm btn-danger btn-action" title="Delete" onclick="return confirmDelete('Are you sure you want to delete this vehicle?');">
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
                        <p class="text-muted mt-3">No vehicles found. <?php echo !empty($search) ? 'Try a different search.' : '<a href="create.php">Add your first vehicle</a>'; ?></p>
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
                <small>Showing <?php echo ($offset + 1); ?> to <?php echo min($offset + $per_page, $total_records); ?> of <?php echo $total_records; ?> vehicles</small>
            </div>
        </div>
    </div>

    <?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
</div>
