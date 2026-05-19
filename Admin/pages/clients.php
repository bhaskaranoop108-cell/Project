<?php
require_once "../classes/database.php";

$obj = new Database;

$rec = $obj->displayClientDetails();
if(isset($_GET['del'])){
    $obj->deleteClient($_GET['del']);
    ?><script>window.location.href="index.php?pages=clients"</script>
    <?php
    exit;
}

?>

<div class="admin-card" style="margin-top:30px;">
    <h2 class="admin-page-title">All Clients</h2>
    <div class="table-responsive">
    <table class="admin-table mt-3">
        <thead>
        <tr>
            <th>Client Id</th>
            <th>User Id</th>
            <th>Client Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($rec as $k): ?>
        <tr>
            <td><?php echo $k['client_id'] ?></td>
            <td><?php echo $k['user_id'] ?></td>
            <td style="font-weight:600;"><?php echo $k['name'] ?></td>
            <td><?php echo $k['phone'] ?></td>
            <td><?php echo $k['email'] ?></td>
            <td><?php echo $k['address'] ?></td>
            <td><a href="index.php?pages=clients&del=<?=$k['client_id']?>" class="btn-admin-action danger">Remove</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>