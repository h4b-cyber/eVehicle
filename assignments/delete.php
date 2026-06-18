<?php
/**
 * Delete Assignment
 */

require_once dirname(__DIR__) . '/auth/auth_check.php';
require_once dirname(__DIR__) . '/config/database.php';

$assignment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($assignment_id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM vehicle_assignments WHERE id = ?');
        $stmt->execute([$assignment_id]);
        header('Location: index.php?success=1');
        exit();
    } catch (Exception $e) {
        header('Location: index.php?error=1');
        exit();
    }
}

header('Location: index.php');
exit();
