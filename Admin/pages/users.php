<?php
require_once "../classes/database.php";

$obj = new Database;

$rec = $obj->getUserData();

if(isset($_GET['del'])){
    $obj->deleteUserData($_GET['del']);
    ?><script>window.location.href="index.php?pages=users"</script><?php
}

?>

<div class="admin-card" style="margin-top:30px;">
    <h2 class="admin-page-title">Total Users</h2>
    <table class="admin-table mt-3">
        <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($rec as $k): ?>
        <tr>
            <td><?php echo $k['user_id'] ?></td>
            <td style="font-weight:600;"><?php echo $k['name'] ?></td>
            <td><?php echo $k['email'] ?></td>
            <td style="color:#94a3b8;"><?php echo $k['password'] ?></td>
            <td><a href="index.php?pages=users&del=<?=$k['user_id'] ?>" class="btn-admin-action danger">Delete</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>