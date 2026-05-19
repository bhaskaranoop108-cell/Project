<?php
require_once "../classes/database.php";

$obj = new Database;

$rec = $obj->subscriptionPage();

?>

<div class="admin-card" style="margin-top:30px;">
    <h2 class="admin-page-title">Subscriptions</h2>
    <table class="admin-table mt-3">
        <thead>
        <tr>
            <th>Sub Id</th>
            <th>Package</th>
            <th>User Id</th>
            <th>User Name</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($rec as $k): ?>
        <tr>
            <td><?php echo $k['sub_id'] ?></td>
            <td style="font-weight:600;"><?php echo $k['package_name'] ?></td>
            <td><?php echo $k['user_id'] ?></td>
            <td><?php echo $k['user_name'] ?></td>
            <td>
              <?php 
                $status = $k['status'];
                $statusColor = $status == 'active' ? '#22c55e' : '#f59e0b';
                $statusBg = $status == 'active' ? 'rgba(34,197,94,0.1)' : 'rgba(245,158,11,0.1)';
              ?>
              <span style="background:<?php echo $statusBg;?>;color:<?php echo $statusColor;?>;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;">
                <?php echo ucfirst($status); ?>
              </span>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>