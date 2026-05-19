<?php 
require_once "classes/database.php"; 

$obj = new Database; 
$message = '';

if (isset($_POST['log'])) {

    if (isset($_POST['email']) && isset($_POST['password']) && $_POST['email'] && $_POST['password'] != null) {
        if ($obj->loginUser($_POST)) {

            if ($_SESSION['user']['is_admin'] != 1) {
                $_SESSION['name'] = $_SESSION['user']['name'];
                $_SESSION['email'] = $_SESSION['user']['email'];
                $_SESSION['user_id'] = $_SESSION['user']['user_id'];

                header('location:index.php');
                exit;
            } else {

                $_SESSION['user'];
                header('location:Admin/index.php');
                exit;
            }
        } else {

            $message = 'Wrong email or password';

        }
    } else {

        $message = 'Please enter email and password';

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Sign In | InvoGen</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- ===== CSS FILES (UNCHANGED) ===== -->
  <link rel="stylesheet" href="./html/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="./html/assets/css/lineicons.css" />

  <style>
    *{box-sizing:border-box;margin:0;padding:0}

    body{
      min-height:100vh;display:flex;align-items:center;justify-content:center;
      font-family:'Inter',sans-serif;
      background:#f8f9ff;
    }

    .login-box{
      max-width:920px;width:95%;
      background:#fff;
      border:1px solid #e2e8f0;
      border-radius:20px;
      box-shadow:0 8px 30px rgba(0,0,0,.06);
      overflow:hidden;
    }

    .login-left{
      background:#eef2ff;
      padding:50px 40px;text-align:center;
      display:flex;flex-direction:column;align-items:center;justify-content:center;
    }
    .login-left .brand{font-size:40px;font-weight:800;margin-bottom:10px}
    .login-left .brand .b1{color:#4f46e5}
    .login-left .brand .b2{color:#0ea5e9}
    .login-left h1{font-weight:700;color:#1e293b;font-size:26px;margin-bottom:8px}
    .login-left p{color:#64748b;margin-top:10px;font-size:15px;line-height:1.6}
    .login-left img{max-width:220px;margin-top:30px;opacity:.85}

    .login-right{padding:50px 40px;background:#fff}
    .login-right h3{color:#1e293b;font-weight:700;font-size:22px;margin-bottom:6px}
    .login-right .subtitle{color:#64748b;font-size:14px;margin-bottom:30px}

    .form-label{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.6px;color:#64748b;margin-bottom:6px}
    .form-control{height:48px;border-radius:10px;border:1.5px solid #e2e8f0;background:#f8fafc;color:#1e293b;padding:10px 16px;font-size:14px;transition:all .2s}
    .form-control::placeholder{color:#94a3b8}
    .form-control:focus{border-color:#4f46e5;box-shadow:0 0 0 3px rgba(79,70,229,.15);background:#fff;color:#1e293b;outline:none}

    .btn-login{height:48px;border-radius:10px;font-weight:700;font-size:15px;background:#4f46e5;border:none;color:#fff;transition:background .2s}
    .btn-login:hover{background:#4338ca}

    .btn-register{height:48px;border-radius:10px;font-weight:600;font-size:14px;background:transparent;border:1.5px solid #4f46e5;color:#4f46e5;transition:all .2s}
    .btn-register:hover{background:#eef2ff;color:#4338ca}

    .error-msg{color:#dc2626;text-align:center;margin-top:15px;font-weight:600;font-size:13px;background:#fef2f2;padding:10px;border-radius:8px;border:1px solid #fecaca}
    .divider-text{color:#94a3b8;font-size:13px}
  </style>

</head>

<body>

  <div class="login-box row g-0">

    <!-- LEFT SIDE -->
    <div class="col-md-6 login-left d-none d-md-flex">

      <div class="brand"><span class="b1">Invo</span><span class="b2">Gen</span></div>

      <h1>Welcome Back</h1>

      <p>
        Sign in to your <strong>Invoice Management System</strong><br>
        and manage your invoices effortlessly.
      </p>

      <img src="./html/assets/images/auth/signin-image.svg"
           class="img-fluid mt-4"
           alt="Login">

    </div>

    <!-- RIGHT SIDE -->
    <div class="col-md-6 login-right">

      <h3>Sign In</h3>
      <p class="subtitle">Enter your credentials to continue</p>

      <form action="#" method="post">

        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email"
                 name="email"
                 class="form-control"
                 placeholder="Enter your email">
        </div>

        <div class="mb-4">
          <label class="form-label">Password</label>
          <input type="password"
                 name="password"
                 class="form-control"
                 placeholder="Enter your password">
        </div>

        <div class="d-grid">
          <button type="submit"
                  name="log"
                  class="btn btn-login">
            Sign In
          </button>
        </div>

        <?php 
            if (!empty($message)) {
                echo '<div class="error-msg">'.$message.'</div>';
            }
        ?>

        <div class="text-center mt-4">
          <p class="divider-text mb-3">Don't have an account?</p>

          <a href="signup.php" class="btn btn-register w-100">
            Create Account
          </a>
        </div>

      </form>

    </div>

  </div>

  <!-- ===== ALL YOUR EXISTING SCRIPTS (UNCHANGED) ===== -->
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