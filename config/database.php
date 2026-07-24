<?php
declare(strict_types=1);

// config/database.php — CHỈ có nhiệm vụ trả về kết nối PDO.
// Không SQL nghiệp vụ ở đây, không echo HTML.

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host   = '127.0.0.1';
        $dbname = 'minishop_cse485'; // dùng lại DB đã tạo ở Phiếu 04
        $user   = 'root';
        $pass   = ''; // XAMPP mặc định pass rỗng, đổi lại nếu máy bạn khác

        $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            die('Loi ket noi CSDL: ' . $e->getMessage());
        }
    }

    return $pdo;
}
