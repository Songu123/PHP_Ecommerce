<?php
require_once __DIR__ . '/../config/database.php';

// Tạo bảng products nếu chưa có
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

try {
    $conn->exec($sql);
    echo "Bảng products đã được tạo thành công!";
    
    // Thêm một số dữ liệu mẫu nếu bảng trống
    $stmt = $conn->query("SELECT COUNT(*) FROM products");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        $sampleData = [
            ['Sản phẩm 1', 100000, 'images/1.jpg'],
            ['Sản phẩm 2', 200000, 'images/2.gif'],
            ['Sản phẩm 3', 300000, 'images/3.jpg']
        ];
        
        $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
        foreach ($sampleData as $data) {
            $stmt->execute($data);
        }
        echo "<br>Đã thêm dữ liệu mẫu!";
    }
    
} catch(PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
}
?>
