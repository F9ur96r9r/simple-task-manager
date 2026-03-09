<h2>All Tasks</h2>

<a href="index.php?page=createTask">Create Task</a>

<br><br>

<table border="1">

    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($tasks as $task): ?>

        <tr>

            <td><?php echo $task['id']; ?></td>

            <td><?php echo $task['title']; ?></td>

            <td><?php echo $task['description']; ?></td>

            <td>
                <?php echo date("Y-m-d H:i", strtotime($task['created_at'])); ?>
            </td>

            <td>

                <a href="index.php?page=editTask&id=<?php echo $task['id']; ?>">
                    Edit
                </a>

                <a href="index.php?page=deleteTask&id=<?php echo $task['id']; ?>">
                    Delete
                </a>

            </td>

        </tr>

    <?php endforeach; ?>

</table>