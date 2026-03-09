<?php

require_once __DIR__ . "/../models/Task.php";

class TaskController
{

    private $task;

    public function __construct()
    {

        $this->task = new Task();
    }

    public function index()
    {

        $tasks = $this->task->getAll();

        require __DIR__ . "/../views/tasks/index.php";
    }

    public function create()
    {

        require __DIR__ . "/../views/tasks/create.php";
    }

    public function store()
    {

        $title = $_POST['title'];
        $description = $_POST['description'];

        $this->task->create($title, $description);

        header("Location: index.php?page=tasks");
    }

    public function edit()
    {

        $id = $_GET['id'];

        $task = $this->task->find($id);

        require __DIR__ . "/../views/tasks/edit.php";
    }

    public function update()
    {

        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];

        $this->task->update($id, $title, $description);

        header("Location: index.php?page=tasks");
    }

    public function delete()
    {

        $id = $_GET['id'];

        $this->task->delete($id);

        header("Location: index.php?page=tasks");
    }
}
