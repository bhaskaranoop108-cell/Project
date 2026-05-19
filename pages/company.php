<?php
require_once "classes/database.php";
$obj = new Database;

if(isset($_POST['submit'])){
     $obj->createCompany($_POST);
}
$rec  = $obj->displayCompanies();

if(isset($_GET['del'])){
    $obj->deleteCompany($_GET['del']);
    ?><script>window.location.href="index.php?page=company"</script>
    <?php
    exit;
}
$userData= [
    'name'=> '',
    'phone'=> '',
    'email'=> '',
    'address'=> '',
    'pincode'=> '',
    'gst'=>''
];
if(isset($_GET['edit'])){
    $userData = $obj->companyDetails($_GET['edit']);
}

if(isset($_POST['update'])){
    $obj->updateCompany($_POST,$_GET['edit']);
    ?><script>window.location.href="index.php?page=company"</script>
    <?php

}
?>

<style>
  .page-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 24px rgba(0,0,0,0.05);
    padding: 32px;
    animation: igFadeIn .5s ease both;
  }
  .page-section-title {
    font-weight: 700; font-size: 18px; color: #1e293b;
    margin-bottom: 20px; position: relative;
    display: inline-block;
  }
  .page-section-title::after {
    content:''; position:absolute;
    bottom:-4px; left:0; width:32px; height:3px;
    background:linear-gradient(90deg,#6366f1,#14b8a6);
    border-radius:3px;
  }
  .page-divider {
    border: none; border-top: 1px solid rgba(0,0,0,0.06);
    margin: 32px 0;
  }
  .form-control, .form-select {
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 10px !important;
    padding: 10px 14px !important;
    font-size: 14px;
    transition: all .25s ease;
  }
  .form-control:focus, .form-select:focus {
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12) !important;
  }
  .form-label {
    font-size: 12px; font-weight: 600;
    text-transform: uppercase; letter-spacing: 0.5px;
    color: #64748b; margin-bottom: 6px;
  }
  .btn-submit {
    background: linear-gradient(135deg,#6366f1,#818cf8);
    border: none; color: #fff; font-weight: 600;
    padding: 10px 28px; border-radius: 10px;
    transition: all .3s ease; font-size: 14px;
  }
  .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99,102,241,0.35);
    color: #fff;
  }
  .data-table {
    width: 100%; border-collapse: separate; border-spacing: 0;
    border-radius: 12px; overflow: hidden;
  }
  .data-table thead th {
    background: linear-gradient(135deg,#1e293b,#334155);
    color: #fff; font-weight: 600; font-size: 12px;
    text-transform: uppercase; letter-spacing: 0.6px;
    padding: 13px 14px; border: none; white-space: nowrap;
  }
  .data-table thead th:first-child { border-radius: 12px 0 0 0; }
  .data-table thead th:last-child  { border-radius: 0 12px 0 0; }
  .data-table tbody td {
    padding: 12px 14px; font-size: 13px; color: #1e293b;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    vertical-align: middle;
  }
  .data-table tbody tr:hover td { background: rgba(99,102,241,0.04); }
  .data-table tbody tr:last-child td { border-bottom: none; }

  .btn-action {
    font-size: 12px; font-weight: 600; padding: 5px 14px;
    border-radius: 6px; border: none; color: #fff;
    transition: all .2s ease; text-decoration: none;
    display: inline-block; cursor: pointer;
  }
  .btn-action:hover { transform: translateY(-1px); color: #fff; }
  .btn-action.remove { background: linear-gradient(135deg,#ef4444,#f87171); }
  .btn-action.edit   { background: linear-gradient(135deg,#f59e0b,#fbbf24); color: #1e293b; }
  .btn-action.edit:hover { color: #1e293b; }
</style>


<div class="container-fluid py-4">

    <div class="page-card">

        <h4 class="page-section-title">Add Company Details</h4>

        <form method="post">
 
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="<?=$userData['name']?>" class="form-control" placeholder="Enter Name">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="number" name="phone" value="<?=$userData['phone'] ?>" class="form-control" placeholder="Phone Number">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?=$userData['email'] ?>" class="form-control" placeholder="example@gmail.com">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" value="<?=$userData['address'] ?>" class="form-control" placeholder="Address">
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Pincode</label>
                    <input type="text" name="pincode" value="<?=$userData['pincode'] ?>" class="form-control" placeholder="Pincode">
                </div>

                <div class="col-md-6">
                    <label class="form-label">GST No.</label>
                    <input type="text" name="gst" value="<?=$userData['gst'] ?>" class="form-control" placeholder="GST Number">
                </div>
            </div>

            <div class="text-end">
                <?php 
                if(isset($_GET['edit'])){?>
                <button type="submit" name="update" class="btn-submit">Update Company</button>

                <?php }else{
                    ?>
                <button type="submit" name="submit" class="btn-submit">Add Company</button>
              <?php  }?>
            </div>

        </form>

        <hr class="page-divider">

        <h4 class="page-section-title">Company List</h4>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Pincode</th>
                        <th>GST</th>
                        <th>Action</th>
                        <th>Action</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach($rec as $k):
                    ?>
                    <tr>
                        <td><?php echo $k['company_id']?></td>
                        <td style="font-weight:600;"><?php echo $k['name']?></td>
                        <td><?php echo $k['phone']?></td>
                        <td><?php echo $k['email']?></td>
                        <td><?php echo $k['address']?></td>
                        <td><?php echo $k['pincode']?></td>
                        <td><?php echo $k['gst']?></td>
                        <td>
                          <a href="index.php?page=company&del=<?=$k['company_id']?>" class="btn-action remove">Remove</a>
                        </td>
                        <td>
                          <a href="index.php?page=company&edit=<?=$k['company_id']?>" class="btn-action edit ms-1">Edit</a>
                        </td>

                    </tr>
                    <?php
                        endforeach;
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</div>
