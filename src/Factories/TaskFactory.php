<?php
require_once __DIR__ . '/../Models/Task.php';

class TaskFactory {
    public static function create($userId, $title, $description, $category, $status = 'Pendente') {
        $task = new Task();
        $task->userId = $userId;
        $task->title = $title;
        $task->description = $description;
        $task->category = $category;
        $task->status = $status;
        return $task;
    }
}