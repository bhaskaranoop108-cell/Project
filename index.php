  <?php
  session_start();
if(!isset($_SESSION['user_id'])){
    header("location:welcome.php");
    exit;
}

  require_once "vendor/autoload.php";
  require_once "components/_head.php";  

  
  ?>

  <body>
    <!-- ======== sidebar-nav start =========== -->
   <?php
        // include_once "components/_sidebar.php"
        $page = $_GET['page'] ?? 'dashboard';

        if($page != 'sub_expiry'){
            require_once "components/_sidebar.php";
}
   ?>
   
   <?php
    $page = $_GET['page'] ?? 'dashboard';
    $fullPage = ($page === 'sub_expiry') ? 'full-page-wrapper' : '';
    ?>
<!-- ======== main-wrapper start =========== -->
<main class="main-wrapper <?php echo $fullPage; ?>">
      <!-- ========== header start ========== -->
     <?php
     require_once "components/_header.php";
     
     ?>
      <!-- ========== header end ========== -->

      <!-- ========== section start ========== -->
      
        <?php
            $_SESSION['name'];
             $_SESSION['email'];
             $_SESSION['user_id'];
            if(isset($_GET['page'])){
              include_once "pages/".$_GET['page'].'.php';
            }else{
              include_once "pages/dashboard.php";
            }
        
        ?>
        
        <!-- end container -->
      <!-- ========== section end ========== -->

      <!-- ========== footer start =========== -->
    <?php
      require_once "components/_footer.php";
    ?>
      <!-- ========== footer end =========== -->
    </main>
    <!-- ======== main-wrapper end =========== -->

    <!-- ========= All Javascript files linkup ======== -->
    <script src="./html/assets/js/bootstrap.bundle.min.js"></script>
    <script src="./html/assets/js/Chart.min.js"></script>
    <script src="./html/assets/js/dynamic-pie-chart.js"></script>
    <script src="./html/assets/js/moment.min.js"></script>
    <script src="./html/assets/js/fullcalendar.js"></script>
    <script src="./html/assets/js/jvectormap.min.js"></script>
    <script src="./html/assets/js/world-merc.js"></script>
    <script src="./html/assets/js/polyfill.js"></script>
    <script src="./html/assets/js/main.js"></script>
  </body>
</html>
