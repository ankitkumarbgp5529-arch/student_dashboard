<?php
// <!-- registered_ankitkumarbgp5529@gmail .com -->
require_once 'db.php';

// Data fetch karne ke liye simple SELECT query
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY id DESC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Task Dashboard</h1>
            <a href="add.php" class="btn btn-primary">+ Add New Task</a>
        </header>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Priority</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tasks)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No tasks found. Add some!</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($task['id']); ?></td>
                            <td><?php echo htmlspecialchars($task['title']); ?></td>
                            <td><?php echo htmlspecialchars($task['description']); ?></td>
                            <td>
                                <span class="badge <?php echo htmlspecialchars(strtolower($task['priority'])); ?>">
                                    <?php echo htmlspecialchars($task['priority']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo htmlspecialchars($task['id']); ?>" class="btn-edit">Edit</a>
                                <a href="delete.php?id=<?php echo htmlspecialchars($task['id']); ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>