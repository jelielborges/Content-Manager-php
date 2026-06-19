<?php
require_once __DIR__ . '/../Models/Task.php';
require_once __DIR__ . '/../Factories/TaskFactory.php';

class TaskController {
    
    private function checkAuth() {
        if (!isset($_SESSION)) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        }
    }

    public function dashboard() {
        $this->checkAuth();
        $taskModel = new Task();
        $tasks = $taskModel->getAllByUser($_SESSION['user_id']);
        require_once __DIR__ . '/../../views/dashboard/index.php';
    }

    public function create() {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $task = TaskFactory::create(
                $_SESSION['user_id'],
                $_POST['title'],
                $_POST['description'],
                $_POST['category']
            );
            if ($task->save()) {
                header('Location: index.php?action=dashboard');
                exit();
            }
        }
        require_once __DIR__ . '/../../views/dashboard/create_task.php';
    }

    public function edit() {
        $this->checkAuth();
        $taskModel = new Task();
        $id = $_GET['id'] ?? null;
        $taskData = $taskModel->find($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskModel->title = $_POST['title'];
            $taskModel->description = $_POST['description'];
            $taskModel->category = $_POST['category'];
            $taskModel->status = $_POST['status'];
            
            if ($taskModel->update($id)) {
                header('Location: index.php?action=dashboard');
                exit();
            }
        }
        require_once __DIR__ . '/../../views/dashboard/edit_task.php';
    }

    public function delete() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $taskModel = new Task();
            $taskModel->delete($id);
        }
        header('Location: index.php?action=dashboard');
        exit();
    }
}