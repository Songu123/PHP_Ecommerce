// Quản lý hiển thị trang
function showPage(page) {
  // Ẩn tất cả các trang
  document.querySelectorAll('.page').forEach(p => {
    p.style.display = 'none';
  });

  // Hiện trang được chọn
  document.getElementById(page).style.display = 'block';

  // Cập nhật tiêu đề
  let titles = {
    'products': 'Quản lý sản phẩm',
    'users': 'Quản lý người dùng', 
    'orders': 'Quản lý đơn hàng'
  };
  document.getElementById('page-title').innerText = titles[page] || 'Dashboard';

  // Cập nhật active menu
  document.querySelectorAll('.sidebar ul li').forEach(li => {
    li.classList.remove('active');
  });
  event.target.classList.add('active');
}

// Các chức năng khác có thể thêm vào đây...
