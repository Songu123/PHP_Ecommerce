<div class="sidebar" id="sidebar">
    <!-- Header -->
    <div class="sidebar-header">
        <div class="logo">
            <img src="./images/logo/user-setting.png" alt="Admin" class="logo-img">
            <h3>Admin Panel</h3>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#" class="nav-link active" onclick="setActivePage(this, 'dashboard')">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="setActivePage(this, 'products')">
                    <i class="fas fa-box"></i>
                    <span>Sản phẩm</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="setActivePage(this, 'users')">
                    <i class="fas fa-users"></i>
                    <span>Người dùng</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="setActivePage(this, 'orders')">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Đơn hàng</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="setActivePage(this, 'reports')">
                    <i class="fas fa-chart-bar"></i>
                    <span>Báo cáo</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="setActivePage(this, 'settings')">
                    <i class="fas fa-cog"></i>
                    <span>Cài đặt</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Footer -->
    <div class="sidebar-footer">
        <div class="user-profile">
            <img src="./images/logo/user-setting.png" alt="User" class="user-avatar">
            <div class="user-info">
                <div class="user-name">Admin</div>
                <div class="user-role">Quản trị viên</div>
            </div>
        </div>
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Đăng xuất</span>
        </a>
    </div>
</div>