<?php
// <!-- registered_ankitkumarbgp5529@gmail .com -->
require_once 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Requirements: DELETE FROM ... WHERE id = ?
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
}

// Delete karne ke baad wapas main dashboard par redirect
header("Location: index.php");
exit;
?>