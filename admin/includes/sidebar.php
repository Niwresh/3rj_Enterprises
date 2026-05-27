<?php
// This is the shared sidebar component
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    /* Main wrapper to handle transitions smoothly */
    body {
        overflow-x: hidden;
    }
    
    /* Sidebar Styles */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 280px;
        height: 100%;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        overflow-y: auto;
        overflow-x: hidden;
    }
    
    /* Custom scrollbar for sidebar */
    .sidebar::-webkit-scrollbar {
        width: 5px;
    }
    
    .sidebar::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
    }
    
    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 5px;
    }
    
    /* Collapsed Sidebar */
    .sidebar.collapsed {
        width: 70px;
    }
    
    .sidebar.collapsed .sidebar-header h2,
    .sidebar.collapsed .sidebar-header p {
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    
    .sidebar.collapsed .menu-item span {
        opacity: 0;
        visibility: hidden;
        width: 0;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    
    .sidebar.collapsed .menu-item {
        justify-content: center;
        padding: 12px 0;
    }
    
    .sidebar.collapsed .menu-item i {
        width: auto;
        font-size: 22px;
        margin: 0;
    }
    
    .sidebar.collapsed .sidebar-header {
        padding: 20px 0;
    }
    
    .sidebar.collapsed .sidebar-header i {
        font-size: 28px;
    }
    
    .sidebar.collapsed .collapse-btn span {
        opacity: 0;
        visibility: hidden;
        width: 0;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    
    .sidebar.collapsed .collapse-btn {
        padding: 15px 0;
        justify-content: center;
    }
    
    .sidebar.collapsed .collapse-btn i {
        margin: 0;
        transform: rotate(180deg);
        transition: transform 0.3s ease;
    }
    
    /* Sidebar Header */
    .sidebar-header {
        padding: 25px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        text-align: center;
        transition: padding 0.3s ease;
    }
    
    .sidebar-header i {
        font-size: 32px;
        margin-bottom: 10px;
        transition: font-size 0.3s ease;
        display: inline-block;
    }
    
    .sidebar-header h2 {
        font-family: 'Orbitron', monospace;
        font-size: 18px;
        margin-bottom: 5px;
        white-space: nowrap;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    
    .sidebar-header p {
        font-size: 11px;
        opacity: 0.8;
        white-space: nowrap;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    
    /* Sidebar Menu */
    .sidebar-menu {
        padding: 20px 0;
    }
    
    .menu-item {
        padding: 12px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        white-space: nowrap;
        overflow: hidden;
    }
    
    .menu-item:hover {
        background: rgba(255,255,255,0.1);
        border-left-color: #f39c12;
    }
    
    .menu-item.active {
        background: rgba(255,255,255,0.15);
        border-left-color: #f39c12;
    }
    
    .menu-item i {
        width: 25px;
        font-size: 18px;
        transition: font-size 0.3s ease;
        flex-shrink: 0;
    }
    
    .menu-item span {
        font-size: 14px;
        font-weight: 500;
        transition: opacity 0.2s ease, visibility 0.2s ease;
        white-space: nowrap;
    }
    
    /* Main Content adjustment - SMOOTH TRANSITION */
    .main-content {
        margin-left: 280px;
        transition: margin-left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        min-height: 100vh;
        width: calc(100% - 280px);
    }
    
    /* When sidebar is collapsed */
    .sidebar.collapsed ~ .main-content,
    .sidebar.collapsed + .main-content {
        margin-left: 70px;
        width: calc(100% - 70px);
    }
    
    /* Collapse Button inside sidebar */
    .collapse-btn {
        position: absolute;
        bottom: 20px;
        left: 0;
        right: 0;
        width: 100%;
        padding: 12px;
        background: rgba(255,255,255,0.1);
        border: none;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        border-top: 1px solid rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
    }
    
    .collapse-btn:hover {
        background: rgba(255,255,255,0.2);
    }
    
    .collapse-btn i {
        transition: transform 0.3s ease;
    }
    
    .collapse-btn span {
        white-space: nowrap;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    
    /* Mobile styles */
    @media (max-width: 768px) {
        .sidebar {
            left: -280px;
            width: 280px;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .sidebar.mobile-open {
            left: 0;
        }
        
        .main-content {
            margin-left: 0 !important;
            width: 100% !important;
        }
        
        /* Show hamburger on mobile only */
        .mobile-hamburger {
            display: flex !important;
        }
        
        /* Override collapsed styles on mobile */
        .sidebar.collapsed {
            width: 280px;
        }
        
        .sidebar.collapsed .menu-item span {
            opacity: 1;
            visibility: visible;
            width: auto;
        }
        
        .sidebar.collapsed .menu-item {
            justify-content: flex-start;
            padding: 12px 25px;
        }
        
        .sidebar.collapsed .menu-item i {
            width: 25px;
            font-size: 18px;
        }
        
        .sidebar.collapsed .sidebar-header h2,
        .sidebar.collapsed .sidebar-header p {
            opacity: 1;
            visibility: visible;
        }
        
        .sidebar.collapsed .sidebar-header {
            padding: 25px 20px;
        }
        
        .sidebar.collapsed .collapse-btn span {
            opacity: 1;
            visibility: visible;
            width: auto;
        }
        
        .sidebar.collapsed .collapse-btn {
            padding: 12px;
            justify-content: center;
            gap: 10px;
        }
        
        .sidebar.collapsed .collapse-btn i {
            transform: rotate(0deg);
        }
    }
    
    /* Desktop only adjustments */
    @media (min-width: 769px) {
        .mobile-hamburger {
            display: none !important;
        }
    }
</style>

<!-- Mobile Hamburger Button (only visible on mobile) -->
<button class="mobile-hamburger" onclick="toggleMobileSidebar()" style="position: fixed; top: 15px; left: 15px; background: white; border: none; width: 40px; height: 40px; border-radius: 8px; cursor: pointer; z-index: 1001; align-items: center; justify-content: center; color: #1e3c72; font-size: 18px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-chart-line"></i>
        <h2>3RJ's Auto</h2>
        <p>Admin Panel</p>
    </div>
    <div class="sidebar-menu">
        <a href="admin_dashboard.php" class="menu-item <?php echo $current_page == 'admin_dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="inventory.php" class="menu-item <?php echo $current_page == 'inventory.php' ? 'active' : ''; ?>">
            <i class="fas fa-warehouse"></i>
            <span>Inventory</span>
        </a>
        <a href="sales.php" class="menu-item <?php echo $current_page == 'sales.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i>
            <span>Sales</span>
        </a>
        <a href="reports.php" class="menu-item <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
            <i class="fas fa-file-alt"></i>
            <span>Reports</span>
        </a>
        <a href="users.php" class="menu-item <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
        <a href="settings.php" class="menu-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>
    </div>
    <button class="collapse-btn" onclick="toggleSidebarCollapse()">
        <i class="fas fa-chevron-left"></i>
        <span>Collapse</span>
    </button>
</div>

<script>
    // Toggle sidebar collapse state (desktop only)
    function toggleSidebarCollapse() {
        const sidebar = document.getElementById('sidebar');
        const collapseBtn = document.querySelector('.collapse-btn');
        
        // Add smooth transition class temporarily if needed
        sidebar.style.transition = 'width 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
        
        sidebar.classList.toggle('collapsed');
        
        // Change button text and icon
        if (sidebar.classList.contains('collapsed')) {
            collapseBtn.innerHTML = '<i class="fas fa-chevron-right"></i><span>Expand</span>';
            localStorage.setItem('sidebarCollapsed', 'true');
        } else {
            collapseBtn.innerHTML = '<i class="fas fa-chevron-left"></i><span>Collapse</span>';
            localStorage.setItem('sidebarCollapsed', 'false');
        }
    }
    
    // Toggle mobile sidebar (slide in/out)
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('mobile-open');
    }
    
    // Load saved sidebar state
    function loadSidebarState() {
        const savedState = localStorage.getItem('sidebarCollapsed');
        const sidebar = document.getElementById('sidebar');
        const collapseBtn = document.querySelector('.collapse-btn');
        
        if (savedState === 'true' && window.innerWidth > 768) {
            sidebar.classList.add('collapsed');
            if (collapseBtn) {
                collapseBtn.innerHTML = '<i class="fas fa-chevron-right"></i><span>Expand</span>';
            }
        } else {
            if (collapseBtn && window.innerWidth > 768) {
                collapseBtn.innerHTML = '<i class="fas fa-chevron-left"></i><span>Collapse</span>';
            }
        }
    }
    
    // Show/hide mobile hamburger button based on screen size
    function checkMobileView() {
        const mobileBtn = document.querySelector('.mobile-hamburger');
        const sidebar = document.getElementById('sidebar');
        
        if (window.innerWidth <= 768) {
            if (mobileBtn) mobileBtn.style.display = 'flex';
            // Ensure sidebar is not collapsed on mobile
            sidebar.classList.remove('collapsed');
        } else {
            if (mobileBtn) mobileBtn.style.display = 'none';
            // Close mobile menu when switching to desktop
            sidebar.classList.remove('mobile-open');
            // Restore saved collapse state on desktop
            const savedState = localStorage.getItem('sidebarCollapsed');
            if (savedState === 'true') {
                sidebar.classList.add('collapsed');
            } else {
                sidebar.classList.remove('collapsed');
            }
        }
    }
    
    // Close mobile sidebar when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            const sidebar = document.getElementById('sidebar');
            const mobileBtn = document.querySelector('.mobile-hamburger');
            
            if (sidebar && mobileBtn && 
                !sidebar.contains(e.target) && 
                !mobileBtn.contains(e.target) &&
                sidebar.classList.contains('mobile-open')) {
                sidebar.classList.remove('mobile-open');
            }
        }
    });
    
    // On window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            checkMobileView();
        }, 250);
    });
    
    // Initialize
    loadSidebarState();
    checkMobileView();
</script>