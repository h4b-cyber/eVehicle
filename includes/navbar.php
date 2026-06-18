<?php
/**
 * Navbar Component
 */
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="/dashboard/dashboard.php">
            <i class="fas fa-truck"></i> Magerwa VTS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="navbar-text me-3">
                        <i class="fas fa-user-circle"></i> <?php echo escape($_SESSION['admin_name'] ?? 'Admin'); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/auth/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
