<?php
namespace App\Models;

use App\Core\Database;
use Exception;

class Review {
    private $db;
    private $table = "reviews";

    public $id;
    public $title;
    public $summary;
    public $content;
    public $image_name;
    public $author_id;
    public $category_id;
    public $created_at;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function create($data){
        $sql = "INSERT INTO " . $this->table . "(title, summary, content, image_name, author_id, category_id, created_at)
                VALUES('". $data['title'] ."', '". $data['summary'] ."', '". $data['content'] ."', '" . $data['image_name'] . "', '". $data['author_id'] ."', '". $data['category_id'] ."', '". $data['created_at']  ."')";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute();        
    }

    public function getAll()
    {
        $sql = "SELECT r.*, a.full_name AS author_name 
                FROM reviews r 
                LEFT JOIN authors a ON r.author_id = a.id 
                ORDER BY r.created_at DESC, r.id DESC";
        $stmt = $this->db->prepare($sql); // đổi $this->db nếu bạn dùng $this->conn hoặc $this->pdo
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT r.*, a.full_name AS author_name, a.email AS author_email, c.name AS category_name
                FROM " . $this->table . " r
                LEFT JOIN authors a ON r.author_id = a.id
                LEFT JOIN categories c ON r.category_id = c.id
                WHERE r.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getByAuthorId($id)
    {
        $sql = "SELECT r.*, c.name AS category_name
                FROM " . $this->table . " r
                LEFT JOIN categories c ON r.category_id = c.id
                WHERE r.author_id = :author_id
                ORDER BY r.created_at DESC, r.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':author_id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getRecent($limit = 6)
    {
        $sql = "SELECT id, title, summary, image_name, created_at 
                FROM reviews 
                ORDER BY created_at DESC, id DESC 
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int) $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update($data) {
        $sql = "UPDATE " . $this->table . " SET title = :title, summary = :summary, content = :content, image_name = :image_name, category_id = :category_id WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $data['id'],
            'title' => $data['title'],
            'summary' => $data['summary'],
            'content' => $data['content'],
            'image_name' => $data['image_name'],
            'category_id' => $data['category_id']
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}