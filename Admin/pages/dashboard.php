<div class="admin-card" style="margin-top:30px;">

    <div class="welcome-card">
        <div style="font-size:48px;margin-bottom:12px;">👋</div>
        <h2>Welcome Back</h2>
        <p><?php echo $_SESSION['user']['name']; ?></p>
    </div>

</div>

<style>

.welcome-card{
    width:100%;
    max-width:100%;  
    background:#ffffff;
    border:1px solid #e2e8f0;
    border-top:4px solid #4f46e5;
    color:#1e293b;
    padding:40px 30px;
    border-radius:16px;
    box-shadow:0 4px 16px rgba(0,0,0,0.06);
    text-align: center;
}

.welcome-card h2{
    margin:0;
    font-size:32px;
    font-weight:800;
    letter-spacing:-0.3px;
}

.welcome-card p{
    margin-top:8px;
    font-size:20px;
    opacity: 0.9;
    font-weight: 500;
}

</style>