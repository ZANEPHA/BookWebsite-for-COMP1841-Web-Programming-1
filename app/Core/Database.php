<?php
    namespace App\Core;

    use PDO;
    use PDOException;

    class Database {
        private $host = "localhost";
        private $db_name = "book_review_db";
        private $username = "root";
        private $password = "@#$%THanhlol123";
        private $connection;

        public function connect() {
            $this->connection = null;

            try {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
                $this->connection = new PDO($dsn, $this->username, $this->password);
                //=== Cấu hình báo lỗi ===//
                $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                //=== Cấu hình kiểu dữ liệu trả về mặc định là mảng ===//
                $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch(PDOException $exception) {
                echo "Lỗi kết nối Database: " . $exception->getMessage();
            }

            return $this->connection;
        }
    }
?>
