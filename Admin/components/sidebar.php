    <style>
  /* White sidebar */
  .left-sidebar {
    background: #ffffff !important;
    border-right: 1px solid #e2e8f0 !important;
  }
  .navbar-logo{
    height:60px;
    width:200px;
    margin-left:50px;
    margin-top:10px;
  }
  .navbar-logo a{
    font-size:32px;
    font-weight: 800;
    text-decoration: none;
    color: #4f46e5;
    letter-spacing: -0.5px;
  }
  .navbar-logo a span{
    color: #0ea5e9;
  }
  #sidebarnav .sidebar-item .sidebar-link {
    color: #64748b !important;
    padding: 11px 20px !important;
    margin: 2px 8px !important;
    border-radius: 8px !important;
    transition: all 0.2s ease !important;
    font-weight: 500 !important;
    font-size: 14px !important;
  }
  #sidebarnav .sidebar-item .sidebar-link:hover {
    background: #eef2ff !important;
    color: #1e293b !important;
  }
  #sidebarnav .sidebar-item .sidebar-link i {
    color: #94a3b8 !important;
    transition: all 0.2s ease !important;
  }
  #sidebarnav .sidebar-item .sidebar-link:hover i {
    color: #4f46e5 !important;
  }
 </style>
   
   
   <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.html" class="text-nowrap logo-img">
            <img src="./html/assets/images/logos/logo.svg" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-6"></i>
          </div>
        </div>
        <div class="navbar-logo">
        <a  href="index.php?pages=dashboard">
          Invo<span>Gen</span>
        </a>
      </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar mt-5" data-simplebar="">
          <ul id="sidebarnav">
            <li class="sidebar-item">
              <a class="sidebar-link" href="index.php?pages=dashboard" aria-expanded="false">
                <i class="ti ti-atom"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <!-- ---------------------------------- -->
            <!-- Dashboard -->
            <!-- ---------------------------------- -->
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="index.php?pages=users" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">Users</span>
                </div>
                
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="index.php?pages=subscriptions" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-shopping-cart"></i>
                  </span>
                  <span class="hide-menu">Subscriptions</span>
                </div>
                
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="index.php?pages=invoices" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Invoices</span>
                </div>
                
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="index.php?pages=clients" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-shopping-cart"></i>
                  </span>
                  <span class="hide-menu">Clients</span>
                </div>
                
              </a>
            </li>
             
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>