<?php
    require_once "classes/database.php";

    $obj = new Database;

    if(isset($_POST['create'])){
        if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password']) && $_POST['name'] && $_POST['email'] && $_POST['password'] != null){

            $user_id =$obj->createRecord($_POST);
                if($user_id){
                    $_SESSION['name'] = $_POST['name'];
                    $_SESSION['email'] = $_POST['email'];
                    $_SESSION['user_id'] = $user_id;
                    header('location:package.php');
                    exit;
                }
            }
        }
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<title>Create Account | InvoGen</title>

<style>
    *{box-sizing:border-box}

    body{
        min-height:100vh;display:flex;align-items:center;justify-content:center;
        font-family:'Inter',sans-serif;
        background:#f8f9ff;
    }

    .glass-card{
        max-width:920px;width:95%;
        background:#fff;
        border-radius:20px;
        padding:48px 45px;
        border:1px solid #e2e8f0;
        box-shadow:0 8px 30px rgba(0,0,0,.06);
        color:#333;
    }

    .glass-card .brand{font-size:36px;font-weight:800;margin-bottom:6px}
    .glass-card .brand .b1{color:#4f46e5}
    .glass-card .brand .b2{color:#0ea5e9}

    .glass-card h1{font-weight:700;margin-bottom:4px;font-size:24px;color:#1e293b}
    .glass-card p.subtitle{color:#64748b;margin-bottom:30px;font-size:14px}

    .form-label{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.6px;color:#64748b;margin-bottom:6px}

    .form-control{background:#f8fafc;border:1.5px solid #e2e8f0;color:#1e293b;padding:12px 14px;border-radius:10px;font-size:14px;transition:all .2s}
    .form-control::placeholder{color:#94a3b8}
    .form-control:focus{background:#fff;border-color:#4f46e5;box-shadow:0 0 0 3px rgba(79,70,229,.15);color:#1e293b;outline:none}

    .btn-register{background:#4f46e5;border:none;padding:14px;font-size:15px;border-radius:12px;font-weight:700;transition:background .2s;color:#fff}
    .btn-register:hover{background:#4338ca;color:#fff}

    .login-link{color:#4f46e5;text-decoration:none;font-weight:600;transition:color .2s}
    .login-link:hover{color:#4338ca;text-decoration:underline}
</style>
</head>
<body>

<div class="glass-card">
    <div class="text-center">
        <div class="brand"><span class="b1">Invo</span><span class="b2">Gen</span></div>
        <h1>Create Your Account</h1>
        <p class="subtitle">Join us and start managing invoices effortlessly</p>
    </div>

    <form method="post" class="row g-4">
        <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="John Doe">
        </div>

        <div class="col-md-6">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="email@example.com">
        </div>

        <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••">
        </div>

        <div class="col-md-6">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" placeholder="Mumbai">
        </div>

        <div class="col-12 text-center mt-4">
            <button  type="submit" name="create" class="btn btn-register w-50 text-white">
                Create Account
            </button>
            <p class="mt-3" style="color:#64748b;font-size:14px;">Already have an account? <a href="log.php" class="login-link">Sign In</a></p>
        </div>

    </form>
</div>

</body>
</html>
