<?php
require_once "../classes/database.php";

$obj = new Database;

$rec = $obj->invoicesData();
if(isset($_GET['del'])){
    $obj->deleteInvoicesData($_GET['del']);
    ?><script>window.location.href="index.php?pages=invoices"</script><?php
}

?>

<div class="admin-card" style="margin-top:30px;">
    <h2 class="admin-page-title">All Invoices</h2>
    <div class="table-responsive">
    <table class="admin-table mt-3">
        <thead>
        <tr>
            <th>Invoice Id</th>
            <th>User Id</th>
            <th>Company</th>
            <th>Customer</th>
            <th>Created At</th>
            <th>Amount</th>
            <th>Client Id</th>
            <th>View</th>
            <th>Download</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($rec as $k): ?>
        <tr>
            <td style="font-weight:600;">#<?php echo $k['invoice_id'] ?></td>
            <td><?php echo $k['user_id'] ?></td>
            <td><?php echo $k['company_name'] ?></td>
            <td><?php echo $k['customer_name'] ?></td>
            <td style="color:#64748b;"><?php echo $k['created_at'] ?></td>
            <td style="font-weight:700;">₹<?php echo $k['total_amount'] ?></td>
            <td><?php echo $k['client_id'] ?></td>
            <td><a href="../pages/invo_temp_view.php?id=<?php echo $k['invoice_id']?>" class="btn-admin-action success">View</a></td>
            <td><a href="../pages/invo_temp_pdf.php?id=<?php echo $k['invoice_id']?>" class="btn-admin-action primary">Download</a></td>
            <td><a href="index.php?pages=invoices&del=<?=$k['invoice_id'] ?>" class="btn-admin-action danger">Delete</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
