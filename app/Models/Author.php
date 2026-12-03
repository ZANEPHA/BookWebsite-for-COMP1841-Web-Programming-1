<?php
namespace App\Models;

use App\Core\Database;

class Author
{
    private $db;
    private $table = "authors";

    public $id;
    public $fullName;
    public $email;
    public $userName;
    public $password;

    
    public function __construct()
    {
        // Khởi tạo kết nối database khi Model được tạo
        $database = new Database();
        $this->db = $database->connect();
    }

    // Hàm lấy toàn bộ danh sách Tác giả
    public function getAll()
    {
        $query = "SELECT id, full_name, email, user_name FROM " . $this->table . " ORDER BY id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(); // Trả về một mảng chứa danh sách author
    }

    public function getById($id)
    {
        $query = "SELECT id, full_name, email, user_name FROM " . $this->table . " Where id = :author_id ORDER BY id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['author_id' => $id]);
        // $stmt->execute(['author_id' => $this->id]);

        return $stmt->fetch(); // Trả về một mảng chứa danh sách author
    }

    public function getByEmail($email)
    {
        $query = "SELECT * FROM " . $this->table . " Where email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO " . $this->table . " (full_name, email, user_name, password) VALUES (:full_name, :email, :user_name, :password)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'user_name' => $data['user_name'],
            'password' => $data['password'],
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE " . $this->table . " 
                SET full_name = :full_name, email = :email, user_name = :user_name 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'        => $id,
            'full_name' => $data['full_name'],
            'email'     => $data['email'],
            'user_name' => $data['user_name']
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM ". $this->table ." WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
