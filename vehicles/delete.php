<?php
/**
 * Delete Vehicle (Confirmation)
 * This is handled via index.php?delete=true&id=X
 * This file is kept for reference purposes
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$vehicle_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($vehicle_id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM vehicles WHERE id = ?');
        $stmt->execute([$vehicle_id]);
        header('Location: index.php?success=1');
        exit();
    } catch (Exception $e) {
        header('Location: index.php?error=1');
        exit();
    }
}

header('Location: index.php');
exit();
