<?php
$id = intval($_GET['id']);
?>

<style>
.template-wrapper {
    max-width: 1100px;
    margin: 40px auto;
    animation: igFadeIn .5s ease both;
}

.template-heading {
    text-align: center; margin-bottom: 40px;
}
.template-heading h3 {
    font-weight: 800; font-size: 26px; color: #1e293b;
    margin-bottom: 8px;
}
.template-heading p {
    color: #64748b; font-size: 15px;
}

.template-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.35s cubic-bezier(.4,0,.2,1);
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    background: #fff;
    border: 1px solid rgba(0,0,0,0.05);
}

.template-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.12);
}

.template-preview {
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 20px;
    position: relative;
    overflow: hidden;
}

.template-preview::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 60px;
    background: linear-gradient(to top, rgba(0,0,0,0.3), transparent);
}

.template-preview.t1 {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
    color: #334155;
}
.template-preview.t2 {
    background: linear-gradient(135deg, #6366f1, #818cf8);
    color: #fff;
}
.template-preview.t3 {
    background: linear-gradient(135deg, #0d9488, #14b8a6);
    color: #ffffff;
}

.template-badge {
    position: absolute;
    top: 12px; right: 12px;
    background: rgba(255,255,255,0.85);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    z-index: 1;
    color: #1e293b;
}

.template-footer {
    padding: 20px 24px;
    text-align: center;
}

.template-footer h5 {
    margin-bottom: 12px;
    font-weight: 700;
    font-size: 16px;
    color: #1e293b;
}

.btn-use-template {
    display: block; width: 100%;
    padding: 10px; border-radius: 10px;
    font-weight: 600; font-size: 14px;
    text-decoration: none;
    transition: all .3s ease;
    text-align: center;
}
.btn-use-template:hover {
    transform: translateY(-1px);
}
.btn-use-template.t1 {
    background: #1e293b;
    color: #fff;
}
.btn-use-template.t1:hover { background: #334155; color:#fff; }
.btn-use-template.t2 {
    background: #4f46e5;
    color: #fff;
}
.btn-use-template.t2:hover { background: #4338ca; color:#fff; }
.btn-use-template.t3 {
    background: #0d9488;
    color: #fff;
}
.btn-use-template.t3:hover { background: #0f766e; color:#fff; }

@media print {
    .sidebar, .header {
        display: none !important;
    }
}
</style>

<div class="template-wrapper">

    <div class="template-heading">
        <h3>Choose Invoice Template</h3>
        <p>Select a design style for your invoice</p>
    </div>

    <div class="row g-4">

        <!-- Template 1 -->
        <div class="col-md-4">
            <div class="card template-card">
                <div class="template-preview t1">
                    <span class="template-badge" style="color:#334155;">Classic</span>
                    Professional Corporate
                </div>
                <div class="template-footer">
                    <h5>Template 1</h5>
                    <a href="index.php?page=invoice_template1&id=<?php echo $id; ?>" 
                       class="btn-use-template t1">
                       Use This Template
                    </a>
                </div>
            </div>
        </div>

        <!-- Template 2 -->
        <div class="col-md-4">
            <div class="card template-card">
                <div class="template-preview t2">
                    <span class="template-badge" style="color:#fff;">Popular</span>
                    Modern Gradient
                </div>
                <div class="template-footer">
                    <h5>Template 2</h5>
                    <a href="index.php?page=invoice_template2&id=<?php echo $id; ?>" 
                       class="btn-use-template t2">
                       Use This Template
                    </a>
                </div>
            </div>
        </div>

        <!-- Template 3 -->
        <div class="col-md-4">
            <div class="card template-card">
                <div class="template-preview t3">
                    <span class="template-badge" style="color:#e2e8f0;">Premium</span>
                    Premium Dark
                </div>
                <div class="template-footer">
                    <h5>Template 3</h5>
                    <a href="index.php?page=invoice_template&id=<?php echo $id; ?>" 
                       class="btn-use-template t3">
                       Use This Template
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>