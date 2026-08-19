<?php

class Database
{
    private $host = "localhost";
    private $dbname = "gov_ai_db";
    private $username = "root";
    private $password = "";

    public $conn;

    public function connect()
    {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            
            // Bổ sung các tùy chọn tối ưu cho PDO
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Báo lỗi dạng Exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     // Trả về dạng mảng kết hợp
                PDO::ATTR_EMULATE_PREPARES   => false,                 // Tắt chế độ giả lập prepared statement (Tăng bảo mật)
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);

        } catch (PDOException $e) {
            // Đẩy lỗi ra ngoài để file gọi API/Backend bắt (try-catch) xử lý JSON phù hợp
            throw new Exception("Lỗi kết nối CSDL: " . $e->getMessage());
        }

        return $this->conn;
    }
}