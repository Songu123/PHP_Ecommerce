-- Thêm cột is_active vào bảng products
-- Chạy script này trong phpMyAdmin hoặc MySQL command line

ALTER TABLE products 
ADD COLUMN is_active TINYINT(1) DEFAULT 1 COMMENT 'Trạng thái sản phẩm: 1=hoạt động, 0=tạm dừng';

-- Cập nhật tất cả sản phẩm hiện có thành trạng thái hoạt động
UPDATE products SET is_active = 1 WHERE is_active IS NULL;

-- Kiểm tra kết quả
SELECT id, name, price, is_active FROM products ORDER BY id DESC;