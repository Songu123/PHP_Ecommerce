# Hướng dẫn sử dụng Dashboard Quản lý Sản phẩm

## Cài đặt ban đầu

1. **Chuẩn bị Database:**
   - Tạo database với tên `ecommerce` trong phpMyAdmin
   - Hoặc chạy câu lệnh SQL: `CREATE DATABASE ecommerce;`

2. **Khởi tạo bảng sản phẩm:**
   - Truy cập: `http://localhost/Learn_PHP/Dashboard/admin/init_database.php`
   - File này sẽ tự động tạo bảng `products` và thêm dữ liệu mẫu

3. **Truy cập Dashboard:**
   - Mở trình duyệt và truy cập: `http://localhost/Learn_PHP/Dashboard/admin/demo.php`

## Các chức năng có sẵn

### 1. Thêm sản phẩm
- Nhấn nút "**+ Thêm sản phẩm**"
- Điền thông tin: Tên sản phẩm, Giá, Hình ảnh
- Nhấn "**Lưu**" để thêm

### 2. Sửa sản phẩm
- Nhấn nút "**Sửa**" ở hàng sản phẩm muốn chỉnh sửa
- Cập nhật thông tin trong modal
- Nhấn "**Lưu**" để cập nhật

### 3. Xóa sản phẩm
- Nhấn nút "**Xóa**" ở hàng sản phẩm muốn xóa
- Xác nhận trong hộp thoại
- Sản phẩm sẽ bị xóa khỏi database

## Cấu trúc file

```
admin/
├── demo.php              # File chính chứa dashboard
├── init_database.php     # File khởi tạo database
├── css/
│   └── style1.css        # File CSS cho giao diện
└── js/
    └── script.js         # File JavaScript

config/
└── database.php          # Cấu hình kết nối database

images/                   # Thư mục chứa hình ảnh sản phẩm
```

## Lưu ý

- Đảm bảo XAMPP/WAMP đang chạy
- Thư mục `images/` cần có quyền ghi (write permission)
- Database `ecommerce` phải tồn tại trước khi chạy
- Hình ảnh upload sẽ được lưu trong thư mục `images/`

## Troubleshooting

**Lỗi kết nối database:**
- Kiểm tra MySQL service đã chạy chưa
- Xem lại thông tin trong file `config/database.php`

**Không upload được hình ảnh:**
- Kiểm tra quyền ghi của thư mục `images/`
- Đảm bảo đường dẫn upload đúng

**Modal không hiển thị:**
- Kiểm tra file CSS và JS đã được load chưa
- Xem console browser để debug lỗi JavaScript
