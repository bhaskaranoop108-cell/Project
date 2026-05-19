<?php
require_once __DIR__ . '/../classes/database.php';
$obj = new Database;

$data = $obj->getUserInvoiceData();

?>

<style>
  .inv-header {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 16px; margin-bottom: 24px;
  }
  .inv-title {
    font-weight: 700; font-size: 24px; color: #1e293b;
    position: relative; display: inline-block;
  }
  .inv-title::after {
    content:''; position:absolute;
    bottom:-6px; left:0; width:40px; height:3px;
    background:linear-gradient(90deg,#6366f1,#14b8a6);
    border-radius:3px;
  }
  .btn-new-invoice {
    background: linear-gradient(135deg,#6366f1,#818cf8);
    border: none; color: #fff; font-weight: 600;
    padding: 10px 24px; border-radius: 10px;
    font-size: 14px; text-decoration: none;
    transition: all .3s ease; display: inline-flex;
    align-items: center; gap: 6px;
  }
  .btn-new-invoice:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99,102,241,0.35);
    color: #fff;
  }
  .inv-table-card {
    background: #fff; border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    overflow: hidden;
    animation: igFadeIn .5s ease both;
  }
  .inv-table {
    width: 100%; border-collapse: separate; border-spacing: 0;
  }
  .inv-table thead th {
    background: linear-gradient(135deg,#1e293b,#334155);
    color: #fff; font-weight: 600; font-size: 12px;
    text-transform: uppercase; letter-spacing: 0.6px;
    padding: 14px 16px; border: none; white-space: nowrap;
  }
  .inv-table tbody td {
    padding: 13px 16px; font-size: 14px; color: #1e293b;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    vertical-align: middle;
  }
  .inv-table tbody tr:hover td { background: rgba(99,102,241,0.04); }
  .inv-table tbody tr:last-child td { border-bottom: none; }

  .btn-view {
    background: linear-gradient(135deg,#22c55e,#14b8a6);
    border: none; color: #fff; font-weight: 600;
    padding: 5px 14px; border-radius: 6px; font-size: 12px;
    text-decoration: none; transition: all .2s ease;
  }
  .btn-view:hover { transform: translateY(-1px); color: #fff; }
  .btn-download {
    background: linear-gradient(135deg,#6366f1,#818cf8);
    border: none; color: #fff; font-weight: 600;
    padding: 5px 14px; border-radius: 6px; font-size: 12px;
    text-decoration: none; transition: all .2s ease;
  }
  .btn-download:hover { transform: translateY(-1px); color: #fff; }
</style>

<section class="section">
  <div class="container-fluid">

    <div class="title-wrapper pt-30">
      <div class="inv-header">
        <h2 class="inv-title">Invoices</h2>
        <a href="index.php?page=create_invoice" class="btn-new-invoice">
          <i class="lni lni-plus"></i> New Invoice
        </a>
      </div>
    </div>

    <div class="inv-table-card">
      <div class="table-responsive">
        <table class="inv-table">
          <thead>
            <tr>
              <th>Invoice Id</th>
              <th>Customer Name</th>
              <th>Created At</th>
              <th>Total Bill</th>
              <th>View PDF</th>
              <th>Download</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($data as $k): ?>
              <tr>
                <td style="font-weight:600;">#<?php echo $k['invoice_id'] ?></td>
                <td><?php echo $k['customer_name'] ?></td>
                <td style="color:#64748b;"><?php echo $k['created_at'] ?></td>
                <td style="font-weight:700;">₹<?php echo $k['total_amount'] ?></td>     
                <td><a href="pages/invo_temp_view.php?id=<?php echo $k['invoice_id']?>" class="btn-view">View</a></td>  
                <td><a href="pages/invo_temp_pdf.php?id=<?php echo $k['invoice_id']?>" class="btn-download">Download</a></td>                 
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>