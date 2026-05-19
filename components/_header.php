<header class="header" style="background:#ffffff;border-bottom:1px solid #e2e8f0;box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-5 col-md-5 col-6">
              <div class="header-left d-flex align-items-center">
                <div class="menu-toggle-btn mr-15">
                  <button id="menu-toggle" class="main-btn primary-btn btn-hover">
                    <i class="lni lni-chevron-left me-2"></i> Menu
                  </button>
                </div>
               
              </div>
            </div>
            <div class="col-lg-7 col-md-7 col-6">
              <div class="header-right">
                <div class="profile-box ml-15">
                  <button class="dropdown-toggle bg-transparent border-0" type="button" id="profile"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="profile-info">
                      <div class="info">
                        <div class="image" style="border:2px solid #6366f1;border-radius:50%;padding:2px;">
                          <img src="./html/assets/images/profile/profile-image.png" alt="" />
                        </div>
                        <div>
                          <h6 class="fw-500" style="color:#1e293b;font-weight:600;"><?php echo $_SESSION['name'] ?></h6>
                          <!-- <p>Admin</p> -->
                           <p style="color:#64748b;font-size:12px;">User</p>
                        </div>
                      </div>
                    </div>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile" style="border-radius:14px;border:1px solid rgba(0,0,0,0.06);box-shadow:0 12px 40px rgba(0,0,0,0.1);padding:8px;">
                    <li>
                      <div class="author-info flex items-center !p-1" style="padding:12px 16px;">
                        <div class="image">
                          <img src="./html/assets/images/profile/profile-image.png" alt="image">
                        </div>
                        <div class="content">
                          <h4 class="text-sm" style="font-weight:600;"><?php  echo $_SESSION['name']  ?></h4>
                          <a class="text-black/40 dark:text-white/40 hover:text-black dark:hover:text-white text-xs" href="#" style="color:#64748b;"><?php  echo $_SESSION['email']  ?></a>
                        </div>
                      </div>
                    </li>
                    <li class="divider"></li>
                  
                  
                    <li class="divider"></li>
                    <li>
                      <a href="logout.php" style="color:#ef4444;font-weight:600;"> <i class="lni lni-exit"></i> Sign Out </a>
                    </li>
                  </ul>
                </div>
                <!-- profile end -->
              </div>
            </div>
          </div>
        </div>
      </header>