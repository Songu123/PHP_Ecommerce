/**
 * Modern Sidebar Management System
 * Handles collapse/expand functionality and navigation state
 */

class SidebarManager {
    constructor() {
        this.sidebar = document.getElementById('sidebar');
        this.sidebarToggle = document.getElementById('sidebarToggle');
        this.navLinks = document.querySelectorAll('.nav-link');
        this.overlay = null;
        
        this.init();
    }
    
    init() {
        this.createMobileOverlay();
        this.bindEvents();
        this.handleResponsive();
        this.loadSavedState();
        this.initializeTooltips();
    }
    
    createMobileOverlay() {
        this.overlay = document.createElement('div');
        this.overlay.className = 'sidebar-overlay';
        document.body.appendChild(this.overlay);
        
        this.overlay.addEventListener('click', () => {
            this.closeMobileSidebar();
        });
    }
    
    bindEvents() {
        // Toggle sidebar collapse/expand
        this.sidebarToggle.addEventListener('click', () => {
            this.toggleSidebar();
        });
        
        // Handle navigation links
        this.navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                this.setActiveLink(link);
                this.handleMobileNavigation();
            });
        });
        
        // Handle window resize
        window.addEventListener('resize', () => {
            this.handleResponsive();
        });
        
        // Handle keyboard navigation
        document.addEventListener('keydown', (e) => {
            this.handleKeyboardNavigation(e);
        });
        
        // Handle outside clicks on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768) {
                if (!this.sidebar.contains(e.target) && !this.sidebarToggle.contains(e.target)) {
                    this.closeMobileSidebar();
                }
            }
        });
    }
    
    toggleSidebar() {
        const isCollapsed = this.sidebar.classList.contains('collapsed');
        
        if (window.innerWidth <= 768) {
            // Mobile behavior
            this.sidebar.classList.toggle('mobile-open');
            this.overlay.classList.toggle('active');
            document.body.style.overflow = this.sidebar.classList.contains('mobile-open') ? 'hidden' : '';
        } else {
            // Desktop behavior
            this.sidebar.classList.toggle('collapsed');
            this.updateToggleIcon();
            this.saveState();
            
            // Trigger custom event for main content adjustment
            window.dispatchEvent(new CustomEvent('sidebarToggle', {
                detail: { collapsed: !isCollapsed }
            }));
        }
    }
    
    updateToggleIcon() {
        const icon = this.sidebarToggle.querySelector('i');
        const isCollapsed = this.sidebar.classList.contains('collapsed');
        
        icon.className = isCollapsed ? 'fas fa-chevron-right' : 'fas fa-chevron-left';
    }
    
    setActiveLink(activeLink) {
        // Remove active class from all links
        this.navLinks.forEach(link => {
            link.classList.remove('active');
        });
        
        // Add active class to clicked link
        activeLink.classList.add('active');
        
        // Save active state
        const linkIndex = Array.from(this.navLinks).indexOf(activeLink);
        localStorage.setItem('activeNavIndex', linkIndex);
        
        // Add visual feedback
        this.showActiveFeedback(activeLink);
    }
    
    showActiveFeedback(link) {
        // Create ripple effect
        const ripple = document.createElement('span');
        ripple.className = 'ripple-effect';
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        `;
        
        const rect = link.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = '50%';
        ripple.style.top = '50%';
        ripple.style.transform = 'translate(-50%, -50%) scale(0)';
        
        link.style.position = 'relative';
        link.appendChild(ripple);
        
        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: translate(-50%, -50%) scale(2);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
        
        setTimeout(() => {
            ripple.remove();
            style.remove();
        }, 600);
    }
    
    handleMobileNavigation() {
        if (window.innerWidth <= 768) {
            setTimeout(() => {
                this.closeMobileSidebar();
            }, 300);
        }
    }
    
    closeMobileSidebar() {
        this.sidebar.classList.remove('mobile-open');
        this.overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    handleResponsive() {
        if (window.innerWidth <= 768) {
            this.sidebar.classList.remove('collapsed');
            this.closeMobileSidebar();
        }
    }
    
    handleKeyboardNavigation(e) {
        // ESC key to close mobile sidebar
        if (e.key === 'Escape' && window.innerWidth <= 768) {
            this.closeMobileSidebar();
        }
        
        // Ctrl + B to toggle sidebar (desktop only)
        if (e.ctrlKey && e.key === 'b' && window.innerWidth > 768) {
            e.preventDefault();
            this.toggleSidebar();
        }
    }
    
    initializeTooltips() {
        // Enhanced tooltip system for collapsed sidebar
        this.navLinks.forEach(link => {
            const tooltip = link.getAttribute('data-tooltip');
            if (tooltip) {
                link.addEventListener('mouseenter', () => {
                    if (this.sidebar.classList.contains('collapsed')) {
                        this.showTooltip(link, tooltip);
                    }
                });
                
                link.addEventListener('mouseleave', () => {
                    this.hideTooltip(link);
                });
            }
        });
    }
    
    showTooltip(element, text) {
        let tooltip = element.querySelector('.custom-tooltip');
        if (!tooltip) {
            tooltip = document.createElement('div');
            tooltip.className = 'custom-tooltip';
            tooltip.style.cssText = `
                position: absolute;
                left: 100%;
                top: 50%;
                transform: translateY(-50%);
                background: #333;
                color: white;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 12px;
                white-space: nowrap;
                z-index: 1000;
                margin-left: 15px;
                opacity: 0;
                transition: all 0.3s ease;
                pointer-events: none;
            `;
            element.appendChild(tooltip);
        }
        
        tooltip.textContent = text;
        setTimeout(() => {
            tooltip.style.opacity = '1';
            tooltip.style.marginLeft = '10px';
        }, 10);
    }
    
    hideTooltip(element) {
        const tooltip = element.querySelector('.custom-tooltip');
        if (tooltip) {
            tooltip.style.opacity = '0';
            tooltip.style.marginLeft = '15px';
            setTimeout(() => {
                tooltip.remove();
            }, 300);
        }
    }
    
    saveState() {
        const isCollapsed = this.sidebar.classList.contains('collapsed');
        localStorage.setItem('sidebarCollapsed', isCollapsed);
    }
    
    loadSavedState() {
        // Load collapsed state
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (isCollapsed && window.innerWidth > 768) {
            this.sidebar.classList.add('collapsed');
            this.updateToggleIcon();
        }
        
        // Load active navigation
        const activeIndex = localStorage.getItem('activeNavIndex');
        if (activeIndex !== null && this.navLinks[activeIndex]) {
            this.navLinks[activeIndex].classList.add('active');
        }
    }
    
    // Public methods for external use
    collapse() {
        if (!this.sidebar.classList.contains('collapsed')) {
            this.toggleSidebar();
        }
    }
    
    expand() {
        if (this.sidebar.classList.contains('collapsed')) {
            this.toggleSidebar();
        }
    }
    
    setActiveByIndex(index) {
        if (this.navLinks[index]) {
            this.setActiveLink(this.navLinks[index]);
        }
    }
    
    setActiveByPage(page) {
        const link = document.querySelector(`[onclick="showPage('${page}')"]`);
        if (link) {
            this.setActiveLink(link);
        }
    }
}

// Enhanced page navigation function
function showPage(page) {
    // Update active state
    if (window.sidebarManager) {
        window.sidebarManager.setActiveByPage(page);
    }
    
    // Hide all page content
    const allPages = document.querySelectorAll('.page-content');
    allPages.forEach(pageEl => {
        pageEl.style.display = 'none';
        pageEl.classList.remove('active');
    });
    
    // Show selected page
    const targetPage = document.getElementById(page + '-page') || 
                      document.querySelector(`[data-page="${page}"]`) ||
                      document.getElementById(page);
    
    if (targetPage) {
        targetPage.style.display = 'block';
        targetPage.classList.add('active');
        
        // Add fade-in animation
        targetPage.style.opacity = '0';
        targetPage.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            targetPage.style.transition = 'all 0.3s ease';
            targetPage.style.opacity = '1';
            targetPage.style.transform = 'translateY(0)';
        }, 10);
    }
    
    // Update URL without page reload (if supported)
    if (history.pushState) {
        history.pushState(null, null, `#${page}`);
    }
    
    // Trigger custom event
    window.dispatchEvent(new CustomEvent('pageChanged', {
        detail: { page: page }
    }));
}

// Initialize sidebar when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.sidebarManager = new SidebarManager();
    
    // Handle initial page load
    const hash = window.location.hash.substring(1);
    if (hash) {
        showPage(hash);
    } else {
        showPage('dashboard'); // Default page
    }
    
    // Handle browser back/forward
    window.addEventListener('popstate', function() {
        const hash = window.location.hash.substring(1);
        if (hash) {
            showPage(hash);
        }
    });
});

// Utility functions for external use
window.SidebarUtils = {
    collapse: () => window.sidebarManager?.collapse(),
    expand: () => window.sidebarManager?.expand(),
    toggle: () => window.sidebarManager?.toggleSidebar(),
    setActive: (page) => window.sidebarManager?.setActiveByPage(page)
};

// CSS injection for animations
const animationStyles = document.createElement('style');
animationStyles.textContent = `
    .page-content {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .nav-link {
        position: relative;
        overflow: hidden;
    }
    
    .sidebar .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transition: left 0.5s ease;
    }
    
    .sidebar .nav-link:hover::before {
        left: 100%;
    }
    
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
`;
document.head.appendChild(animationStyles);