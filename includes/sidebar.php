<?php
/**
 * Sidebar Component
 */
$current_page = basename($_SERVER['PHP_SELF']);
$current_section = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="sidebar bg-dark">
    <div class="sidebar-header p-3 border-bottom border-secondary">
        <h5 class="text-white mb-0">
            <i class="fas fa-truck-pickup"></i> Menu
        </h5>
    </div>
    <ul class="sidebar-nav list-unstyled p-3">
        <li class="sidebar-item">
            <a href="/dashboard/dashboard.php" 
               class="sidebar-link <?php echo $current_section === 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
        </li>
        <li class="sidebar-item">
            <a href="/clients/index.php" 
               class="sidebar-link <?php echo $current_section === 'clients' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Clients
            </a>
        </li>
        <li class="sidebar-item">
            <a href="/vehicles/index.php" 
               class="sidebar-link <?php echo $current_section === 'vehicles' ? 'active' : ''; ?>">
                <i class="fas fa-car"></i> Vehicles
            </a>
        </li>
        <li class="sidebar-item">
            <a href="/assignments/index.php" 
               class="sidebar-link <?php echo $current_section === 'assignments' ? 'active' : ''; ?>">
                <i class="fas fa-link"></i> Assignments
            </a>
        </li>
        <li class="sidebar-item">
            <a href="/records/index.php" 
               class="sidebar-link <?php echo isset($_GET['module']) && $_GET['module'] === 'records' ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> Records
            </a>
        </li>
        <li class="sidebar-divider my-3"></li>
        <li class="sidebar-item">
            <a href="/auth/logout.php" class="sidebar-link text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>
