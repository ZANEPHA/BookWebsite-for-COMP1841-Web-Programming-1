<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Category
{
    private $db;
    private $table = "categories";

    public $id;
    public $name;
    public $description;
    public $position;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function create($data)
    {
        try {
        $stmtPos = $this->db->query("SELECT DISTINCT position FROM " . $this->table . " ORDER BY position ASC");
        $positions = $stmtPos->fetchAll(PDO::FETCH_COLUMN);
        $nextPosition = 1;
        foreach ($positions as $pos) {
        if ((int)$pos === $nextPosition) {
            $nextPosition++;
        } elseif ((int)$pos > $nextPosition) {
            break;
        }
    }
        $sql = "INSERT INTO " . $this->table . " (name, description, position) VALUES (:name, :description, :position)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'position' => $nextPosition,
        ]);
        } catch (\PDOException $e) {
            // Handle the exception (e.g., log it, rethrow it, etc.)
            throw new \Exception("Error creating category: " . $e->getMessage());
        }
    }

    public function count()
    {
        $query = "SELECT COUNT(*) FROM " . $this->table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
    public function getAll()
    {
        $query = "SELECT id, name, description, position FROM " . $this->table . " ORDER BY position ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(); // Trả về một mảng chứa danh sách author
    }

    public function getById($id) {
        $query = "SELECT id, name, description, position FROM " . $this->table . " Where id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data) {
        $sql = "UPDATE " . $this->table . " SET name = :name, description = :description WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $data['id'],
            'name' => $data['name'],
            'description' => $data['description']
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM ". $this->table ." WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
