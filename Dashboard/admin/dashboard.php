<?php
require_once __DIR__ . '/../config/database.php';

// Xử lý các yêu cầu POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = '';
    
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'toggle_status':
                    if (isset($_POST['id'])) {
                        // Lấy trạng thái hiện tại
                        $stmt = $conn->prepare("SELECT is_active FROM products WHERE id = ?");
                        $stmt->execute([$_POST['id']]);
                        $currentStatus = $stmt->fetchColumn();
                        
                        // Đổi trạng thái
                        $newStatus = $currentStatus ? 0 : 1;
                        $stmt = $conn->prepare("UPDATE products SET is_active = ? WHERE id = ?");
                        
                        if ($stmt->execute([$newStatus, $_POST['id']])) {
                            $statusText = $newStatus ? 'kích hoạt' : 'vô hiệu hóa';
                            $response = "Đã {$statusText} sản phẩm thành công!";
                        } else {
                            $response = 'Lỗi khi cập nhật trạng thái sản phẩm!';
                        }
                    }
                    break;
                    
                case 'get':
                    if (isset($_POST['id'])) {
                        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
                        $stmt->execute([$_POST['id']]);
                        $product = $stmt->fetch(PDO::FETCH_ASSOC);
                        echo json_encode($product);
                        exit;
                    }
                    break;
            }
        } else {
            // Thêm hoặc sửa sản phẩm
            $name = $_POST['name'] ?? '';
            $price = $_POST['price'] ?? 0;
            $id = $_POST['id'] ?? '';
            
            $imagePath = '';
            
            // Xử lý upload hình ảnh
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../images/';
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $imagePath = './images/' . $fileName;
                }
            }
            
            if ($id) {
                // Sửa sản phẩm
                if ($imagePath) {
                    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?");
                    $stmt->execute([$name, $price, $imagePath, $id]);
                } else {
                    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ? WHERE id = ?");
                    $stmt->execute([$name, $price, $id]);
                }
                $response = 'Cập nhật sản phẩm thành công!';
            } else {
                // Thêm sản phẩm mới (mặc định is_active = 1)
                if ($imagePath) {
                    $stmt = $conn->prepare("INSERT INTO products (name, price, image, is_active) VALUES (?, ?, ?, 1)");
                    $stmt->execute([$name, $price, $imagePath]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO products (name, price, is_active) VALUES (?, ?, 1)");
                    $stmt->execute([$name, $price]);
                }
                $response = 'Thêm sản phẩm thành công!';
            }
        }
    } catch (PDOException $e) {
        $response = 'Lỗi database: ' . $e->getMessage();
    }
    
    echo $response;
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Quản Trị</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
  <?php include_once './includes/sidebar.php'; ?>
  
  <main class="main-content">
    <header class="header">
      <h2 id="page-title">
        <i class="fas fa-box"></i>
        Quản lý sản phẩm
      </h2>
    </header>

    <!-- Quản lý sản phẩm -->
    <section class="card page" id="products">
      <div class="card-header">
        <button class="btn btn-add" onclick="openModal()">
          <i class="fas fa-plus"></i>
          Thêm sản phẩm
        </button>
      </div>
      <div class="table-container">
        <table id="product-table">
          <thead>
            <tr>
              <th><i class="fas fa-hashtag"></i> ID</th>
              <th><i class="fas fa-tag"></i> Tên sản phẩm</th>
              <th><i class="fas fa-dollar-sign"></i> Giá</th>
              <th><i class="fas fa-image"></i> Hình ảnh</th>
              <th><i class="fas fa-toggle-on"></i> Trạng thái</th>
              <th><i class="fas fa-cogs"></i> Hành động</th>
            </tr>
          </thead>
          <tbody>
          <?php
          // Lấy dữ liệu từ cơ sở dữ liệu
          try {
            $stmt = $conn->query("SELECT * FROM products ORDER BY id DESC");
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($products)) {
              foreach ($products as $p) {
                // Xử lý trường hợp is_active không tồn tại (cho database cũ)
                $isActive = isset($p['is_active']) ? $p['is_active'] : 1;
                $statusClass = $isActive ? 'active' : 'inactive';
                $statusText = $isActive ? 'Hoạt động' : 'Tạm dừng';
                $toggleClass = $isActive ? 'toggle-on' : 'toggle-off';
                
                echo "<tr class='product-row {$statusClass}'>";
                echo "<td>" . htmlspecialchars($p['id']) . "</td>";
                echo "<td>" . htmlspecialchars($p['name']) . "</td>";
                echo "<td>" . number_format($p['price']) . " VND</td>";
                echo "<td><img src='./images/" . htmlspecialchars($p['image']) . "' alt='" . htmlspecialchars($p['name']) . "' width='50' style='border-radius: 4px;'></td>";
                echo "<td>";
                echo "<div class='status-toggle {$toggleClass}' onclick='toggleProductStatus(" . $p['id'] . ", this)'>";
                echo "<div class='toggle-slider'></div>";
                echo "<span class='status-text'>{$statusText}</span>";
                echo "</div>";
                echo "</td>";
                echo "<td>";
                echo "<button class='btn btn-edit' onclick='editProduct(" . $p['id'] . ")'><i class='fas fa-edit'></i> Sửa</button>";
                echo "</td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='6'>Không có sản phẩm nào</td></tr>";
            }
            } catch (PDOException $e) {
            echo "<tr><td colspan='6'>Lỗi: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
            }
          ?>
        </tbody>
      </table>
      </div>
    </section>
  </main>


  <div class="modal" id="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3 id="modal-title">
        <i class="fas fa-plus-circle"></i>
        Thêm sản phẩm
      </h3>
      <form id="product-form" enctype="multipart/form-data">
        <input type="hidden" id="product-id" name="id" value="">
        
        <div class="form-group">
          <input type="text" id="product-name" name="name" placeholder="Tên sản phẩm" required>
        </div>
        
        <div class="form-group">
          <input type="number" id="product-price" name="price" placeholder="Giá (VND)" required step="0.01" min="0">
        </div>
        
        <div class="form-group">
          <input type="file" id="product-image" name="image" accept="image/*">
          <small>* Chỉ chọn hình ảnh mới nếu muốn thay đổi</small>
        </div>
        
        <div class="actions">
          <button type="submit" class="btn btn-add">
            <i class="fas fa-save"></i>
            Lưu
          </button>
          <button type="button" class="btn btn-cancel" onclick="closeModal()">
            <i class="fas fa-times"></i>
            Hủy
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Đóng modal
    function closeModal() {
      const modal = document.getElementById('modal');
      modal.classList.remove('show');
      setTimeout(() => {
        modal.style.display = 'none';
      }, 300);
      document.getElementById('product-form').reset();
      document.getElementById('product-id').value = '';
      document.getElementById('modal-title').innerHTML = '<i class="fas fa-plus-circle"></i> Thêm sản phẩm';
    }

    // Mở modal (thêm hoặc sửa)
    function openModal(id = null, name = '', price = '') {
      const modal = document.getElementById('modal');
      modal.style.display = 'flex';
      setTimeout(() => {
        modal.classList.add('show');
      }, 10);
      
      document.getElementById('product-id').value = id || '';
      document.getElementById('product-name').value = name;
      document.getElementById('product-price').value = price;
      
      if (id) {
        document.getElementById('modal-title').innerHTML = '<i class="fas fa-edit"></i> Sửa sản phẩm';
      } else {
        document.getElementById('modal-title').innerHTML = '<i class="fas fa-plus-circle"></i> Thêm sản phẩm';
      }
    }

    // Hàm sửa sản phẩm
    function editProduct(id) {
      // Lấy thông tin sản phẩm từ server
      const formData = new FormData();
      formData.append('action', 'get');
      formData.append('id', id);
      
      fetch(window.location.href, {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(product => {
        openModal(product.id, product.name, product.price);
      })
      .catch(error => {
        console.error('Lỗi:', error);
        alert('Không thể lấy thông tin sản phẩm');
      });
    }

    // Hàm toggle trạng thái sản phẩm
    function toggleProductStatus(id, toggleElement) {
      if (confirm('Bạn có chắc chắn muốn thay đổi trạng thái sản phẩm này?')) {
        const formData = new FormData();
        formData.append('action', 'toggle_status');
        formData.append('id', id);
        
        // Thêm loading state
        toggleElement.classList.add('loading');
        
        fetch(window.location.href, {
          method: 'POST',
          body: formData
        })
        .then(response => response.text())
        .then(data => {
          toggleElement.classList.remove('loading');
          
          if (data.includes('thành công')) {
            // Toggle visual state
            const isCurrentlyOn = toggleElement.classList.contains('toggle-on');
            
            if (isCurrentlyOn) {
              toggleElement.classList.remove('toggle-on');
              toggleElement.classList.add('toggle-off');
              toggleElement.querySelector('.status-text').textContent = 'Tạm dừng';
              
              // Update row style
              const row = toggleElement.closest('tr');
              row.classList.remove('active');
              row.classList.add('inactive');
            } else {
              toggleElement.classList.remove('toggle-off');
              toggleElement.classList.add('toggle-on');
              toggleElement.querySelector('.status-text').textContent = 'Hoạt động';
              
              // Update row style
              const row = toggleElement.closest('tr');
              row.classList.remove('inactive');
              row.classList.add('active');
            }
            
            // Show success message
            showNotification(data, 'success');
          } else {
            showNotification('Lỗi: ' + data, 'error');
          }
        })
        .catch(error => {
          toggleElement.classList.remove('loading');
          console.error('Lỗi:', error);
          showNotification('Lỗi khi thay đổi trạng thái sản phẩm', 'error');
        });
      }
    }
    
    // Hàm hiển thị thông báo
    function showNotification(message, type = 'info') {
      // Tạo notification element
      const notification = document.createElement('div');
      notification.className = `notification ${type}`;
      notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
      `;
      
      // Thêm vào body
      document.body.appendChild(notification);
      
      // Auto remove sau 5 giây
      setTimeout(() => {
        if (notification.parentElement) {
          notification.remove();
        }
      }, 5000);
    }

    // Xử lý gửi form bằng AJAX
    document.getElementById('product-form').addEventListener('submit', function (event) {
      event.preventDefault(); // Ngăn gửi form tự động

      const formData = new FormData(this);
      fetch(window.location.href, {
        method: 'POST',
        body: formData
      })
        .then(response => response.text())
        .then(data => {
          alert(data.includes('thành công') ? data : 'Lỗi: ' + data);
          if (data.includes('thành công')) {
            closeModal();
            location.reload(); // Tải lại trang để cập nhật danh sách
          }
        })
        .catch(error => alert('Lỗi: ' + error));
    });
  </script>


  <script src="js/sidebar-simple.js"></script>
  <script src="js/script.js"></script>

</body>

</html>