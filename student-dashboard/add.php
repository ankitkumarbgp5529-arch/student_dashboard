<?php
// <!-- registered_ankitkumarbgp5529@gmail .com -->
require_once 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $priority = $_POST['priority'];

    // Simple Student-level validation
    if (empty($title)) {
        $errors[] = "Title is required.";
    }

    if (empty($errors)) {
        // Requirements ke mutabik Prepared Statement use kiya hai
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description, priority) VALUES (?, ?, ?)");
        if ($stmt->execute([$title, $description, $priority])) {
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-container">
        <h2>Add New Task</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): echo htmlspecialchars($error) . "<br>"; endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="add.php" method="POST">
            <div class="form-group">
                <label>Task Title:</label>
                <input type="text" name="title" required placeholder="E.g., Complete PHP Assignment">
            </div>
            
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" rows="4" placeholder="Brief details about the task..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Priority:</label>
                <select name="priority">
                    <option value="High">High</option>
                    <option value="Medium" selected>Medium</option>
                    <option value="Low">Low</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Task</button>
                <a href="index.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>