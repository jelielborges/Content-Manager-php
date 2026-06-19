<?php
require_once __DIR__ . '/../../config/Database.php';

class Task {
    private $db;
    public $id;
    public $userId;
    public $title;
    public $description;
    public $category;
    public $status;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function save() {
        $query = "INSERT INTO tasks (user_id, title, description, category, status) 
                  VALUES (:user_id, :title, :description, :category, :status)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':user_id' => $this->userId,
            ':title' => $this->title,
            ':description' => $this->description,
            ':category' => $this->category,
            ':status' => $this->status
        ]);
    }

    public function getAllByUser($userId) {
        $query = "SELECT * FROM tasks WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $query = "SELECT * FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id) {
        $query = "UPDATE tasks SET title = :title, description = :description, 
                  category = :category, status = :status WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':title' => $this->title,
            ':description' => $this->description,
            ':category' => $this->category,
            ':status' => $this->status,
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $query = "DELETE FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
}