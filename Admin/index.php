<?php 
session_start();

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>InvoGen Admin Panel</title>
  <link rel="shortcut icon" type="image/png" href="./html/assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="./html/assets/css/styles.min.css" />
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
      background: #f0f2f5 !important;
      -webkit-font-smoothing: antialiased;
    }

    .admin-page-title {
      font-weight: 700; font-size: 22px; color: #1e293b;
      margin-bottom: 20px; position: relative; display: inline-block;
    }
    .admin-page-title::after {
      content:''; position:absolute;
      bottom:-4px; left:0; width:36px; height:3px;
      background:#4f46e5;
      border-radius:3px;
    }

    .admin-table {
      width: 100%; border-collapse: separate; border-spacing: 0;
      border-radius: 12px; overflow: hidden;
      box-shadow: 0 2px 12px rgba(0,0,0,0.04);
      background: #fff;
    }
    .admin-table thead th {
      background: #1e293b;
      color: #fff; font-weight: 600; font-size: 12px;
      text-transform: uppercase; letter-spacing: 0.6px;
      padding: 13px 16px; border: none; white-space: nowrap;
    }
    .admin-table thead th:first-child { border-radius: 12px 0 0 0; }
    .admin-table thead th:last-child  { border-radius: 0 12px 0 0; }
    .admin-table tbody td {
      padding: 12px 16px; font-size: 14px; color: #1e293b;
      border-bottom: 1px solid rgba(0,0,0,0.05);
      vertical-align: middle;
    }
    .admin-table tbody tr:hover td { background: rgba(99,102,241,0.04); }
    .admin-table tbody tr:last-child td { border-bottom: none; }

    .btn-admin-action {
      font-size: 12px; font-weight: 600; padding: 5px 14px;
      border-radius: 6px; border: none; color: #fff;
      transition: all .2s ease; text-decoration: none; display: inline-block;
    }
    .btn-admin-action:hover { transform: translateY(-1px); color: #fff; }
    .btn-admin-action.danger { background: #ef4444; }
    .btn-admin-action.success { background: #16a34a; }
    .btn-admin-action.primary { background: #4f46e5; }

    .admin-card {
      background: #fff; border-radius: 16px;
      border: 1px solid rgba(0,0,0,0.05);
      box-shadow: 0 4px 20px rgba(0,0,0,0.04);
      padding: 28px; margin-bottom: 24px;
    }
  </style>
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" style="margin-top:-60px">

    <!--  App Topstrip -->
    
    <!-- Sidebar Start -->
    <?php 
     require_once "components/sidebar.php";
    ?>
        <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
     <?php 
        require_once "components/header.php"; 
     ?>
      <!--  Header End -->
      <div class="body-wrapper-inner">
        <div class="container-fluid">
          <!--  Row 1 -->
        <?php 
        $_SESSION['user']['name'];
        $_SESSION['user']['email'];
        if(isset($_GET['pages'])){
              include_once "pages/".$_GET['pages'].'.php';
            }else{
              include_once "pages/dashboard.php";
            }

        ?>
         
      </div>
    </div>
  </div>
  <script src="././html/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="././html/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="././html/assets/js/sidebarmenu.js"></script>
  <script src="././html/assets/js/app.min.js"></script>
  <script src="././html/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="././html/assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="././html/assets/js/dashboard.js"></script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>