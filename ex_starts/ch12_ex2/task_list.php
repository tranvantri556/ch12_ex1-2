<!DOCTYPE html>
<html>
<head>
    <title>Task List Manager</title>
</head>
<body>
    <h1>Task List Manager</h1>
    <h2>Your Tasks</h2>

    <?php if (empty($_SESSION['task_list'])) : ?>
        <p>No tasks in the list.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($_SESSION['task_list'] as $id => $task) : ?>
                <li>
                    <?php echo htmlspecialchars($task); ?>
                    <form action="index.php" method="post" style="display:inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="taskid" value="<?php echo $id; ?>">
                        <input type="submit" value="Delete">
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Add Task</h2>
    <form action="index.php" method="post">
        <input type="hidden" name="action" value="add">
        <label>Task:</label>
        <input type="text" name="newtask">
        <input type="submit" value="Add">
    </form>
</body>
</html>
