<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("location:index.php");
    exit;
}

require_once "classes/database.php";

$obj = new Database;
$rec = $obj->getData();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InvoGen | Invoice Management System</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="./html/assets/css/bootstrap.min.css">

    <!-- Icons -->
    <link rel="stylesheet" href="./html/assets/css/lineicons.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Inter',sans-serif;
            background:#f4f7ff;
            color:#1e293b;
        }

        a{
            text-decoration:none;
        }

        /* NAVBAR */

        .navbar-custom{
            background:#fff;
            padding:18px 0;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
            position:sticky;
            top:0;
            z-index:1000;
        }

        .logo{
            font-size:30px;
            font-weight:800;
        }

        .logo .blue{
            color:#4f46e5;
        }

        .logo .dark{
            color:#111827;
        }

        .nav-btn{
            padding:10px 22px;
            border-radius:8px;
            font-size:14px;
            font-weight:600;
            transition:0.3s;
        }

        .login-btn{
            color:#4f46e5;
            margin-right:10px;
        }

        .signup-btn{
            background:#4f46e5;
            color:#fff;
        }

        .signup-btn:hover{
            background:#4338ca;
            color:#fff;
        }

        /* HERO */

        .hero{
            padding:110px 0 80px;
        }

        .hero h1{
            font-size:58px;
            font-weight:800;
            line-height:1.2;
            margin-bottom:20px;
            color:#111827;
        }

        .hero h1 span{
            color:#4f46e5;
        }

        .hero p{
            color:#64748b;
            font-size:17px;
            line-height:1.8;
            margin-bottom:30px;
        }

        .hero-buttons{
            display:flex;
            gap:15px;
            flex-wrap:wrap;
        }

        .hero-btn{
            background:red;
            color:#fff;
            padding:14px 28px;
            border-radius:10px;
            font-weight:600;
            transition:0.3s;
        }

        .hero-btn:hover{
            background:#4338ca;
            color:#fff;
        }

        .hero-outline{
            border:2px solid #4f46e5;
            color:#4f46e5;
            padding:12px 26px;
            border-radius:10px;
            font-weight:600;
            transition:0.3s;
        }

        .hero-outline:hover{
            background:#4f46e5;
            color:#fff;
        }

        /* HERO CARD */

        .hero-card{
            background:#fff;
            border-radius:20px;
            padding:30px;
            box-shadow:0 10px 35px rgba(79,70,229,0.12);
            position:relative;
            overflow:hidden;
        }

        .hero-card::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:6px;
            background:#4f46e5;
        }

        .invoice-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
        }

        .status{
            background:#dcfce7;
            color:#16a34a;
            padding:6px 14px;
            border-radius:20px;
            font-size:13px;
            font-weight:600;
        }

        .invoice-row{
            display:flex;
            justify-content:space-between;
            padding:14px 0;
            border-bottom:1px solid #eee;
        }

        .invoice-row:last-child{
            border:none;
        }

        .invoice-row span{
            color:#64748b;
        }

        .invoice-row strong{
            color:#111827;
        }

        /* SECTION */

        .section{
            padding:90px 0;
        }

        .section-title{
            text-align:center;
            margin-bottom:60px;
        }

        .section-title h2{
            font-size:42px;
            font-weight:800;
            margin-bottom:10px;
        }

        .section-title span{
            color:#4f46e5;
        }

        .section-title p{
            color:#64748b;
        }

        /* FEATURE */

        .feature-box{
            background:#fff;
            padding:35px 25px;
            border-radius:18px;
            text-align:center;
            height:100%;
            transition:0.3s;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        .feature-box:hover{
            transform:translateY(-6px);
        }

        .feature-icon{
            width:75px;
            height:75px;
            background:#eef2ff;
            border-radius:18px;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 20px;
        }

        .feature-icon i{
            font-size:32px;
            color:#4f46e5;
        }

        .feature-box h3{
            margin-bottom:12px;
            font-size:21px;
            font-weight:700;
        }

        .feature-box p{
            color:#64748b;
            line-height:1.7;
        }

        /* STEPS */

        .steps{
            background:#eef2ff;
        }

        .step-box{
            text-align:center;
            padding:30px;
        }

        .step-number{
            width:75px;
            height:75px;
            background:#4f46e5;
            color:#fff;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 20px;
            font-size:28px;
            font-weight:700;
            box-shadow:0 8px 20px rgba(79,70,229,0.3);
        }

        .step-box h4{
            font-weight:700;
            margin-bottom:10px;
        }

        .step-box p{
            color:#64748b;
        }

        /* PRICING */

        .price-card{
            background:#fff;
            padding:40px 30px;
            border-radius:20px;
            text-align:center;
            position:relative;
            transition:0.3s;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
            height:100%;
        }

        .price-card:hover{
            transform:translateY(-6px);
        }

        .popular{
            border:2px solid #4f46e5;
        }

        .popular-tag{
            position:absolute;
            top:-12px;
            right:20px;
            background:#4f46e5;
            color:#fff;
            padding:6px 14px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
        }

        .price-card h3{
            font-size:24px;
            margin-bottom:15px;
            font-weight:700;
        }

        .price{
            font-size:52px;
            font-weight:800;
            color:#4f46e5;
            margin-bottom:25px;
        }

        .price small{
            font-size:16px;
            color:#64748b;
        }

        .price-card ul{
            list-style:none;
            padding:0;
            margin-bottom:30px;
        }

        .price-card ul li{
            padding:10px 0;
            color:#555;
        }

        .btn-plan{
            display:inline-block;
            background:#4f46e5;
            color:#fff;
            padding:12px 30px;
            border-radius:10px;
            font-weight:600;
            transition:0.3s;
        }

        .btn-plan:hover{
            background:#4338ca;
            color:#fff;
        }

        /* CTA */

        .cta{
            padding:100px 20px;
            background:linear-gradient(135deg,#4f46e5,#6366f1);
            text-align:center;
            color:#fff;
        }

        .cta h2{
            font-size:44px;
            font-weight:800;
            margin-bottom:20px;
        }

        .cta p{
            font-size:18px;
            margin-bottom:30px;
        }

        .cta-btn{
            background:#fff;
            color:#4f46e5;
            padding:14px 30px;
            border-radius:10px;
            font-weight:700;
            display:inline-block;
        }

        /* FOOTER */

        footer{
            background:#fff;
            padding:25px 0;
            text-align:center;
        }

        footer p{
            color:#64748b;
            margin-bottom:10px;
        }

        footer a{
            color:#4f46e5;
            margin:0 10px;
        }

        /* RESPONSIVE */

        @media(max-width:768px){

            .hero{
                text-align:center;
                padding:80px 0;
            }

            .hero h1{
                font-size:40px;
            }

            .hero-buttons{
                justify-content:center;
            }

            .hero-card{
                margin-top:40px;
            }

            .section-title h2{
                font-size:32px;
            }
        }

    </style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar-custom">

    <div class="container d-flex justify-content-between align-items-center">

        <a href="welcome1.php" class="logo">
            <span class="blue">Invo</span><span class="dark">Gen</span>
        </a>

        <div>
            <a href="log.php" class="nav-btn login-btn">Login</a>

            <a href="signup.php" class="nav-btn signup-btn">
                Get Started
            </a>
        </div>

    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1>
                    Create Smart <span>Invoices</span> for Your Business
                </h1>

                <p>
                    Manage clients, create professional invoices,
                    use templates, and export PDF invoices easily
                    from one dashboard.
                </p>

                <div class="hero-buttons">

                    <a href="signup.php" class="hero-btn">
                        Start Free
                    </a>

                    <a href="log.php" class="hero-outline">
                        Login
                    </a>

                </div>

            </div>

            <div class="col-lg-5 offset-lg-1">

                <div class="hero-card">

                    <div class="invoice-header">

                        <h4>Invoice Preview</h4>

                        <div class="status">
                            Paid
                        </div>

                    </div>

                    <div class="invoice-row">
                        <span>Invoice ID</span>
                        <strong>#INV-001</strong>
                    </div>

                    <div class="invoice-row">
                        <span>Client</span>
                        <strong>Acme Corp</strong>
                    </div>

                    <div class="invoice-row">
                        <span>Amount</span>
                        <strong>₹12,500</strong>
                    </div>

                    <div class="invoice-row">
                        <span>Date</span>
                        <strong>15 May 2026</strong>
                    </div>

                    <div class="invoice-row">
                        <span>Template</span>
                        <strong>Modern</strong>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FEATURES -->

<section class="section">

    <div class="container">

        <div class="section-title">

            <h2>
                Why Choose <span>InvoGen</span>?
            </h2>

            <p>
                Everything you need to manage invoices professionally
            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <div class="feature-box">

                    <div class="feature-icon">
                        <i class="lni lni-files"></i>
                    </div>

                    <h3>Templates</h3>

                    <p>
                        Beautiful invoice templates for every business.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-box">

                    <div class="feature-icon">
                        <i class="lni lni-users"></i>
                    </div>

                    <h3>Clients</h3>

                    <p>
                        Manage all your clients from one dashboard.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-box">

                    <div class="feature-icon">
                        <i class="lni lni-download"></i>
                    </div>

                    <h3>PDF Export</h3>

                    <p>
                        Download invoices instantly as PDF files.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-box">

                    <div class="feature-icon">
                        <i class="lni lni-bar-chart"></i>
                    </div>

                    <h3>Dashboard</h3>

                    <p>
                        Track invoices and business activity easily.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- STEPS -->

<section class="section steps">

    <div class="container">

        <div class="section-title">

            <h2>
                Get Started in <span>3 Steps</span>
            </h2>

        </div>

        <div class="row">

            <div class="col-md-4">

                <div class="step-box">

                    <div class="step-number">1</div>

                    <h4>Create Account</h4>

                    <p>
                        Sign up and create your account.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="step-box">

                    <div class="step-number">2</div>

                    <h4>Add Company</h4>

                    <p>
                        Add company and client information.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="step-box">

                    <div class="step-number">3</div>

                    <h4>Create Invoice</h4>

                    <p>
                        Generate and export invoices instantly.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- PRICING -->

<section class="section">

    <div class="container">

        <div class="section-title">

            <h2>
                Pricing <span>Plans</span>
            </h2>

            <p>
                Choose the best plan for your business
            </p>

        </div>

        <div class="row g-4 justify-content-center">

            <?php
            $i = 0;

            if(!empty($rec)):
            foreach($rec as $k):

            $i++;
            $popular = ($i == 2) ? "popular" : "";
            ?>

            <div class="col-lg-4 col-md-6">

                <div class="price-card <?php echo $popular; ?>">

                    <?php if($i == 2){ ?>
                        <div class="popular-tag">
                            Popular
                        </div>
                    <?php } ?>

                    <h3><?php echo $k['name']; ?></h3>

                    <div class="price">
                        ₹<?php echo $k['price']; ?>
                        <small>/month</small>
                    </div>

                    <ul>
                        <li><?php echo $k['invoices']; ?> Invoices / Month</li>
                        <li>Unlimited Clients</li>
                        <li>PDF Export</li>
                        <li>Premium Templates</li>
                    </ul>

                    <a href="signup.php" class="btn-plan">
                        Get Started
                    </a>

                </div>

            </div>

            <?php
            endforeach;
            endif;
            ?>

        </div>

    </div>

</section>

<!-- CTA -->

<section class="cta">

    <div class="container">

        <h2>
            Ready to Create Your First Invoice?
        </h2>

        <p>
            Join InvoGen today and simplify your invoicing workflow.
        </p>

        <a href="signup.php" class="cta-btn">
            Create Free Account
        </a>

    </div>

</section>

<!-- FOOTER -->

<footer>

    <div class="container">

        <p>
            © 2026 InvoGen. All Rights Reserved.
        </p>

        <div>
            <a href="#">Terms</a>
            <a href="#">Privacy</a>
        </div>

    </div>

</footer>

<script src="./html/assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>