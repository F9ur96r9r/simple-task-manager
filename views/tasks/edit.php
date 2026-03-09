<h2>Edit Task</h2>

<form action="index.php?page=updateTask" method="POST">

    <input type="hidden" name="id" value="<?php echo $task['id']; ?>">

    <input type="text" name="title" value="<?php echo $task['title']; ?>">

    <br><br>

    <textarea name="description"><?php echo $task['description']; ?></textarea>

    <br><br>

    <button type="submit">
        Update
    </button>

</form>