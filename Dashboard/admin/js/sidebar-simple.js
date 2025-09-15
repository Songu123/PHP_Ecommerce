// Simple Sidebar JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mainContent = document.querySelector('.main-content');
    
    // Toggle sidebar collapse/expand
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        
        // Save state in localStorage
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    });
    
    // Load saved state
    const savedState = localStorage.getItem('sidebarCollapsed');
    if (savedState === 'true') {
        sidebar.classList.add('collapsed');
    }
    
    // Handle mobile
    if (window.innerWidth <= 768) {
        sidebar.classList.remove('collapsed');
        // Create overlay for mobile
        createMobileOverlay();
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768) {
            sidebar.classList.remove('collapsed');
            sidebar.classList.remove('mobile-open');
            if (!document.querySelector('.sidebar-overlay')) {
                createMobileOverlay();
            }
        } else {
            const overlay = document.querySelector('.sidebar-overlay');
            if (overlay) {
                overlay.remove();
            }
            sidebar.classList.remove('mobile-open');
        }
    });
    
    // Mobile sidebar toggle
    if (window.innerWidth <= 768) {
        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('mobile-open');
            const overlay = document.querySelector('.sidebar-overlay');
            if (overlay) {
                overlay.classList.toggle('active');
            }
        });
    }
});

// Set active page function
function setActivePage(element, page) {
    // Remove active class from all nav links
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => link.classList.remove('active'));
    
    // Add active class to clicked element
    element.classList.add('active');
    
    // Close mobile sidebar if open
    if (window.innerWidth <= 768) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.querySelector('.sidebar-overlay');
        
        setTimeout(() => {
            sidebar.classList.remove('mobile-open');
            if (overlay) {
                overlay.classList.remove('active');
            }
        }, 150);
    }
    
    // Handle page navigation (if you have different pages)
    showPage(page);
}

// Show page function (simplified)
function showPage(page) {
    // Hide all page content
    const allPages = document.querySelectorAll('.page-content');
    allPages.forEach(pageEl => {
        pageEl.style.display = 'none';
    });
    
    // Show selected page
    const targetPage = document.getElementById(page + '-page') || 
                      document.querySelector(`[data-page="${page}"]`) ||
                      document.getElementById(page);
    
    if (targetPage) {
        targetPage.style.display = 'block';
    }
    
    // Update page title if exists
    const pageTitle = document.getElementById('page-title');
    if (pageTitle) {
        const pageTitles = {
            'dashboard': 'Dashboard',
            'products': 'Quản lý sản phẩm',
            'users': 'Quản lý người dùng', 
            'orders': 'Quản lý đơn hàng',
            'reports': 'Báo cáo thống kê',
            'settings': 'Cài đặt hệ thống'
        };
        pageTitle.textContent = pageTitles[page] || 'Dashboard';
    }
    
    console.log('Navigating to page:', page);
}

// Create mobile overlay
function createMobileOverlay() {
    if (window.innerWidth <= 768 && !document.querySelector('.sidebar-overlay')) {
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        document.body.appendChild(overlay);
        
        overlay.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
        });
    }
}

// Add tooltips for collapsed sidebar
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const span = link.querySelector('span');
        if (span) {
            link.setAttribute('title', span.textContent);
        }
    });
});

// Close mobile sidebar when clicking outside
document.addEventListener('click', function(e) {
    if (window.innerWidth <= 768) {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const overlay = document.querySelector('.sidebar-overlay');
        
        if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
            sidebar.classList.remove('mobile-open');
            if (overlay) {
                overlay.classList.remove('active');
            }
        }
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // ESC to close mobile sidebar
    if (e.key === 'Escape' && window.innerWidth <= 768) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.querySelector('.sidebar-overlay');
        sidebar.classList.remove('mobile-open');
        if (overlay) {
            overlay.classList.remove('active');
        }
    }
    
    // Ctrl+B to toggle sidebar (desktop only)
    if (e.ctrlKey && e.key === 'b' && window.innerWidth > 768) {
        e.preventDefault();
        document.getElementById('sidebarToggle').click();
    }
});