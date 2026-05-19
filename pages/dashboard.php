  <?php


  require_once "classes/database.php";
  $obj = new Database;
  // echo $_SESSION['user_id'];
  $total_clients =$obj->totalClients();
  $total_invoices = $obj->totalInvoices();
  $this_month_invoices = $obj->monthInvoices();
  $today= $obj->todayInvoices($_POST);
  $total_limit = $obj->checkSubscriptionPack(); 
  $today_invoices = $today['total'];

  
  $rec = $obj->hotClients();

  $table_invoices = $today['invoice'];
  $total_limit = max(1, $total_limit); 
  $percentage = min(100, ($this_month_invoices / $total_limit) * 100);
  ?>

<style>
  .dash-stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 28px 24px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: all .3s cubic-bezier(.4,0,.2,1);
    animation: igFadeIn .5s ease both;
    position: relative;
    overflow: hidden;
  }
  .dash-stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 4px;
  }
  .dash-stat-card.c1::before { background: linear-gradient(90deg,#8b5cf6,#6366f1); }
  .dash-stat-card.c2::before { background: linear-gradient(90deg,#22c55e,#14b8a6); }
  .dash-stat-card.c3::before { background: linear-gradient(90deg,#3b82f6,#6366f1); }
  .dash-stat-card.c4::before { background: linear-gradient(90deg,#f59e0b,#f97316); }

  .dash-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 36px rgba(0,0,0,0.1);
  }
  .dash-stat-card .stat-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; color: #fff;
    margin-bottom: 16px;
  }
  .dash-stat-card .stat-icon.purple { background: linear-gradient(135deg,#8b5cf6,#6366f1); }
  .dash-stat-card .stat-icon.green  { background: linear-gradient(135deg,#22c55e,#14b8a6); }
  .dash-stat-card .stat-icon.blue   { background: linear-gradient(135deg,#3b82f6,#6366f1); }
  .dash-stat-card .stat-icon.amber  { background: linear-gradient(135deg,#f59e0b,#f97316); }

  .dash-stat-card .stat-label {
    font-size: 12px; font-weight: 600;
    text-transform: uppercase; letter-spacing: 0.6px;
    color: #64748b; margin-bottom: 4px;
  }
  .dash-stat-card .stat-value {
    font-size: 30px; font-weight: 800;
    color: #1e293b;
  }

  .dash-stat-card:nth-child(1) { animation-delay:.05s; }
  .dash-stat-card:nth-child(2) { animation-delay:.12s; }
  .dash-stat-card:nth-child(3) { animation-delay:.19s; }
  .dash-stat-card:nth-child(4) { animation-delay:.26s; }

  .usage-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    padding: 28px;
    animation: igFadeIn .6s ease both;
    animation-delay: .3s;
  }
  .usage-card .card-title {
    font-weight: 700; font-size: 18px; color: #1e293b;
  }
  .usage-bar-track {
    height: 14px; border-radius: 20px;
    background: #e2e8f0; overflow: hidden;
  }
  .usage-bar-fill {
    height: 100%; border-radius: 20px;
    background: linear-gradient(90deg, #6366f1, #14b8a6);
    transition: width 1.2s ease;
    font-size: 10px; font-weight: 700; color: #fff;
    display: flex; align-items: center; justify-content: center;
  }

  .section-title {
    font-weight: 700; font-size: 20px; color: #1e293b;
    margin-bottom: 16px;
    position: relative; display: inline-block;
  }
  .section-title::after {
    content: ''; position: absolute;
    bottom: -4px; left: 0; width: 36px; height: 3px;
    background: linear-gradient(90deg,#6366f1,#14b8a6);
    border-radius: 3px;
  }

  .dash-table {
    width: 100%; border-collapse: separate; border-spacing: 0;
    border-radius: 12px; overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    background: #fff;
  }
  .dash-table thead th {
    background: linear-gradient(135deg, #1e293b, #334155);
    color: #fff; font-weight: 600; font-size: 12px;
    text-transform: uppercase; letter-spacing: 0.6px;
    padding: 13px 16px; border: none; white-space: nowrap;
  }
  .dash-table thead th:first-child { border-radius: 12px 0 0 0; }
  .dash-table thead th:last-child  { border-radius: 0 12px 0 0; }
  .dash-table tbody td {
    padding: 12px 16px; font-size: 14px; color: #1e293b;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    vertical-align: middle; transition: all .2s ease;
  }
  .dash-table tbody tr:hover td { background: rgba(99,102,241,0.04); }
  .dash-table tbody tr:last-child td { border-bottom: none; }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.js" type="text/javascript"></script>

<script>
  $(document).ready(function(){
      $.ajax({
        type:'POST',
        url:'ajax.php',
        data:{
        },
        success:function(result){
             result = JSON.parse(result);
            console.log(result);
            if(result.status == 'expired'){
              window.location.href="index.php?page=sub_expiry";
              
            }
        }
      })
  })
</script>
<section class="section">
  <div class="container-fluid">

    <!-- ========== title-wrapper start ========== -->
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">

        <div class="col-md-6">
          <div class="title">
            <h2>Dashboard</h2>
          </div>
        </div>

        <div class="col-md-6">
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item">
                  <a href="">Dashboard</a>
                </li>
              </ol>
            </nav>
          </div>
        </div>

      </div>
    </div>
    <!-- ========== title-wrapper end ========== -->

    <!-- Stat Cards -->
    <div class="row g-4 mb-4">

      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="dash-stat-card c1">
          <div class="stat-icon purple"><i class="lni lni-cart-full"></i></div>
          <div class="stat-label">Total Clients</div>
          <div class="stat-value"><?php echo $total_clients ?></div>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="dash-stat-card c2">
          <div class="stat-icon green"><i class="lni lni-dollar"></i></div>
          <div class="stat-label">Total Invoices</div>
          <div class="stat-value"><?php echo $total_invoices ?></div>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="dash-stat-card c3">
          <div class="stat-icon blue"><i class="lni lni-credit-cards"></i></div>
          <div class="stat-label">This Month</div>
          <div class="stat-value"><?php echo $this_month_invoices ?></div>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="dash-stat-card c4">
          <div class="stat-icon amber"><i class="lni lni-user"></i></div>
          <div class="stat-label">Today Invoices</div>
          <div class="stat-value"><?php echo $today_invoices ?></div>
        </div>
      </div>

    </div>


    <!-- Usage Bar -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="usage-card">
          <h5 class="card-title mb-3">Invoice Usage</h5>
          <div class="d-flex justify-content-between mb-2">
            <span style="color:#64748b;font-size:13px;">
              Limit: <strong style="color:#1e293b;"><?php echo $total_limit; ?></strong>
            </span>
            <span style="color:#64748b;font-size:13px;">
              Used: <strong style="color:#1e293b;"><?php echo $this_month_invoices; ?></strong>
            </span>
          </div>
          <div class="usage-bar-track">
            <div class="usage-bar-fill"
                 style="width: <?php echo $percentage; ?>%;">
              <?php echo round($percentage); ?>%
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Tables Row -->
    <div class="row g-4">

      <!-- Left Table -->
      <div class="col-lg-6">
        <h2 class="section-title">Today's Invoices</h2>
        <table class="dash-table">
          <thead>
          <tr>
            <th>Invoice Id</th>
            <th>Customer Name</th>
            <th>Total Bill</th>
            <th>View</th>
            <th>Download</th>
          </tr>
          </thead>
          <tbody>
            <?php if(!empty($table_invoices)): ?>
                <?php foreach($table_invoices as $k): ?>
                <tr>
                    <td><?php echo $k['invoice_id'] ?></td>
                    <td><?php echo $k['customer_name'] ?></td>
                    <td style="font-weight:600;">₹<?php echo $k['total_amount'] ?></td>
                    <td>
                        <a href="pages/invo_temp_view.php?id=<?php echo $k['invoice_id']?>" 
                          class="btn btn-success btn-sm">View</a>
                    </td>
                    <td>
                        <a href="pages/invo_temp_pdf.php?id=<?php echo $k['invoice_id']?>" 
                          class="btn btn-primary btn-sm">Download</a>
                    </td>
                </tr>
                <?php endforeach; ?>

            <?php else: ?>
            <tr>
                <td colspan="5" class="text-center" style="color:#94a3b8;padding:24px;">
                    No invoices created today
                </td>
            </tr>
            <?php endif; ?>

          </tbody>
        </table>
      </div>

      <!-- Right Table -->
      <div class="col-lg-6">
        <h2 class="section-title">Hot Clients</h2>
        <table class="dash-table">
          <thead>
          <tr>
            <th>Client Id</th>
            <th>Client Name</th>
            <th>Total Invoices</th>
          </tr>
          </thead>
          <tbody>
            <?php if(!empty($rec)): ?>
                <?php foreach($rec as $k): ?>
                <tr>
                    <td><?php echo $k['client_id'] ?></td>
                    <td><?php echo $k['name'] ?></td>
                    <td style="font-weight:600;"><?php echo $k['total_invoices'] ?></td>
                </tr>
                <?php endforeach; ?>

            <?php else: ?>
            <tr>
                <td colspan="3" class="text-center" style="color:#94a3b8;padding:24px;">
                    No clients available
                </td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>

  </div>
</section>