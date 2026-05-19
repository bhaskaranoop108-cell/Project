<?php
// session_start();
if(!isset($_SESSION['user_id'])){
    header("location:../../log.php"); // Adjust path if needed
    exit;
}
?>
<div class="main-content full-page-center">
    <div class="expiry-card">
        <div class="expiry-icon">⏰</div>
        <h1>Subscription Expired</h1>
        <p>Your monthly subscription has ended. Renew now to continue creating invoices and managing your business.</p>
        <a href="package.php" class="btn-renew">Renew Now</a>
    </div>
</div>

<style>
/* Full page centered layout */
.full-page-center {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 88vh;
    padding: 20px;
    background: #f8f9ff;
}

.full-page-wrapper {
    margin-left: 0 !important;
    padding: 0 !important;
    width: 100% !important;
}

/* White card */
.expiry-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 60px 40px;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
    text-align: center;
    max-width: 480px;
    width: 100%;
}

.expiry-icon {
    font-size: 56px;
    margin-bottom: 16px;
}

/* Heading */
.expiry-card h1 {
    font-size: 28px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 16px;
}

/* Subtext */
.expiry-card p {
    font-size: 15px;
    color: #64748b;
    margin-bottom: 32px;
    line-height: 1.6;
}

/* Renew button */
.btn-renew {
    background: #f59e0b;
    border: none;
    color: #ffffff;
    font-weight: 700;
    padding: 14px 40px;
    font-size: 15px;
    border-radius: 12px;
    transition: background 0.2s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-renew:hover {
    background: #d97706;
    color: #ffffff;
}

/* Responsive */
@media(max-width: 576px) {
    .expiry-card {
        padding: 40px 24px;
    }
    .expiry-card h1 {
        font-size: 24px;
    }
    .expiry-card p {
        font-size: 14px;
    }
}
</style>