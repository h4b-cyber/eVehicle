<?php
/**
 * Records Listing Page with Export Functionality
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$page_title = 'Records - Magerwa Vehicle Tracking';
$error = '';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 15;
$offset = ($page - 1) * $per_page;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_query = '';
$search_params = [];

if (!empty($search)) {
    $search_query = ' WHERE va.plate_number LIKE ? OR c.names LIKE ? OR v.model_name LIKE ? OR v.manufacturer_company LIKE ?';
    $search_param = '%' . likeEscape($search) . '%';
    $search_params = [$search_param, $search_param, $search_param, $search_param];
}

// Sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'assigned_at';
$order = isset($_GET['order']) && $_GET['order'] === 'ASC' ? 'ASC' : 'DESC';
$valid_sorts = ['plate_number', 'client_name', 'model_name', 'assigned_at'];
if (!in_array($sort, $valid_sorts)) {
    $sort = 'assigned_at';
}

try {
    // Get total count
    $stmt = $pdo->prepare('
        SELECT COUNT(*) as total FROM vehicle_assignments va
        INNER JOIN clients c ON va.client_id = c.id
        INNER JOIN vehicles v ON va.vehicle_id = v.id' . $search_query
    );
    $stmt->execute($search_params);
    $total_records = $stmt->fetch()['total'];
    $total_pages = ceil($total_records / $per_page);

    // Get records
    $stmt = $pdo->prepare('
        SELECT va.plate_number, c.names as client_name, c.telephone as client_telephone,
               v.model_name, v.manufacturer_company, v.chassis_number, va.assigned_at
        FROM vehicle_assignments va
        INNER JOIN clients c ON va.client_id = c.id
        INNER JOIN vehicles v ON va.vehicle_id = v.id' . $search_query . '
        ORDER BY ' . $sort . ' ' . $order . '
        LIMIT ? OFFSET ?
    ');
    $stmt->execute(array_merge($search_params, [$per_page, $offset]));
    $records = $stmt->fetchAll();

    // Get all records for export (no pagination)
    $stmt = $pdo->prepare('
        SELECT va.plate_number, c.names as client_name, c.telephone as client_telephone,
               v.model_name, v.manufacturer_company, v.chassis_number, va.assigned_at
        FROM vehicle_assignments va
        INNER JOIN clients c ON va.client_id = c.id
        INNER JOIN vehicles v ON va.vehicle_id = v.id' . $search_query . '
        ORDER BY ' . $sort . ' ' . $order
    );
    $stmt->execute($search_params);
    $all_records = $stmt->fetchAll();

} catch (Exception $e) {
    $error = 'Error loading records: ' . $e->getMessage();
    $records = [];
    $all_records = [];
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
                    <i class="fas fa-list"></i> All Records
                </h1>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo escape($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Search and Export Bar -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="search-bar">
                        <form method="GET" class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Search records..." value="<?php echo escape($search); ?>">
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
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-success btn-sm" onclick="exportTableToExcel('recordsTable', 'vehicle_records')">
                            <i class="fas fa-file-excel"></i> Excel
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="exportTableToPDF('recordsTable', 'vehicle_records')">
                            <i class="fas fa-file-pdf"></i> PDF
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="printTable('recordsTable')">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>
            </div>

            <!-- Records Table -->
            <div class="table-responsive">
                <?php if (count($records) > 0): ?>
                    <table class="table" id="recordsTable">
                        <thead>
                            <tr>
                                <th>
                                    <a href="?sort=plate_number&order=<?php echo ($sort === 'plate_number' && $order === 'ASC') ? 'DESC' : 'ASC'; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="color: white; text-decoration: none;">
                                        Plate Number
                                        <?php if ($sort === 'plate_number'): ?>
                                            <i class="fas fa-sort-<?php echo $order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?sort=client_name&order=<?php echo ($sort === 'client_name' && $order === 'ASC') ? 'DESC' : 'ASC'; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="color: white; text-decoration: none;">
                                        Client Name
                                        <?php if ($sort === 'client_name'): ?>
                                            <i class="fas fa-sort-<?php echo $order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>Client Phone</th>
                                <th>
                                    <a href="?sort=model_name&order=<?php echo ($sort === 'model_name' && $order === 'ASC') ? 'DESC' : 'ASC'; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="color: white; text-decoration: none;">
                                        Vehicle Model
                                        <?php if ($sort === 'model_name'): ?>
                                            <i class="fas fa-sort-<?php echo $order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>Manufacturer</th>
                                <th>Chassis Number</th>
                                <th>
                                    <a href="?sort=assigned_at&order=<?php echo ($sort === 'assigned_at' && $order === 'ASC') ? 'DESC' : 'ASC'; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="color: white; text-decoration: none;">
                                        Assignment Date
                                        <?php if ($sort === 'assigned_at'): ?>
                                            <i class="fas fa-sort-<?php echo $order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $record): ?>
                                <tr>
                                    <td><span class="badge bg-primary"><?php echo escape($record['plate_number']); ?></span></td>
                                    <td><?php echo escape($record['client_name']); ?></td>
                                    <td><?php echo escape($record['client_telephone']); ?></td>
                                    <td><?php echo escape($record['model_name']); ?></td>
                                    <td><?php echo escape($record['manufacturer_company']); ?></td>
                                    <td><?php echo escape($record['chassis_number']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($record['assigned_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="text-muted mt-3">No records found. <?php echo !empty($search) ? 'Try a different search.' : 'Start by assigning vehicles to clients.'; ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">First</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">Previous</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">Next</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">Last</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

            <div class="text-center text-muted mt-3">
                <small>Showing <?php echo count($records) > 0 ? ($offset + 1) : 0; ?> to <?php echo min($offset + $per_page, $total_records); ?> of <?php echo $total_records; ?> records</small>
            </div>
        </div>
    </div>

    <?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
</div>
