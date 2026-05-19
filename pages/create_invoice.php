<?php
require_once "classes/database.php";

$obj = new Database;
   $userData = $obj->displayClients($_POST);
    // print_r($userData);
    $comp = $obj->displayCompanies($_POST);

if (isset($_POST['submit'])) {
    if( $obj->checkSubscription($_POST)){
        $rec = $obj->createInvoice($_POST);         
        echo "<script>
            window.location.href='index.php?page=choose_template&id=$rec';
          </script>";
        exit;

    }else{
        echo "<script>alert('Invoices Limit reached')</script>";
    }

 



}   
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Invoice</title>

    <script src="https://code.jquery.com/jquery-3.7.1.js" type="text/javascript"></script>

    <style>
        .ci-card {
          background: #fff;
          border-radius: 16px;
          border: 1px solid rgba(0,0,0,0.05);
          box-shadow: 0 4px 24px rgba(0,0,0,0.05);
          padding: 32px;
          animation: igFadeIn .5s ease both;
        }
        .ci-section-title {
          font-weight: 700; font-size: 18px; color: #1e293b;
          text-align: center; margin-bottom: 20px;
          position: relative;
        }
        .ci-section-title::after {
          content:''; display:block; margin:8px auto 0;
          width:40px; height:3px;
          background:linear-gradient(90deg,#6366f1,#14b8a6);
          border-radius:3px;
        }
        .ci-divider {
          border:none; border-top:1px solid rgba(0,0,0,0.06);
          margin:28px 0;
        }
        .ci-select {
          margin-bottom: 16px;
        }
        .ci-items-header {
          display: flex; justify-content: space-between;
          align-items: center; margin-bottom: 16px;
        }
        .ci-items-header h3 {
          font-weight: 700; font-size: 18px; color: #1e293b; margin: 0;
        }
        .btn-add-item {
          background: linear-gradient(135deg,#22c55e,#14b8a6);
          border: none; color: #fff; font-weight: 600;
          padding: 8px 18px; border-radius: 8px;
          font-size: 13px; transition: all .3s ease;
        }
        .btn-add-item:hover {
          transform: translateY(-1px);
          box-shadow: 0 4px 12px rgba(20,184,166,0.35);
          color: #fff;
        }

        .table1 {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 8px;
        }
        .table1 .form-label {
          font-size: 11px; font-weight: 600;
          text-transform: uppercase; letter-spacing: 0.5px;
          color: #64748b; margin-bottom: 4px;
        }
        .table1 .form-control {
          border: 1.5px solid #e2e8f0;
          border-radius: 8px;
          padding: 8px 10px;
          font-size: 13px;
        }
        .table1 .form-control:focus {
          border-color: #6366f1;
          box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }

        .btn-del-item {
          background: linear-gradient(135deg,#ef4444,#f87171);
          border: none; color: #fff; font-weight: 600;
          padding: 6px 12px; border-radius: 6px;
          font-size: 12px; transition: all .2s ease;
        }
        .btn-del-item:hover { transform: translateY(-1px); }

        .btn-create-invoice {
          background: linear-gradient(135deg,#6366f1,#818cf8);
          border: none; color: #fff; font-weight: 700;
          padding: 12px 36px; border-radius: 12px;
          font-size: 15px; transition: all .3s ease;
          letter-spacing: 0.3px;
        }
        .btn-create-invoice:hover {
          transform: translateY(-2px);
          box-shadow: 0 8px 24px rgba(99,102,241,0.4);
          color: #fff;
        }
    </style>
</head>

<body>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col">

                <div class="ci-card">
                    <form method="post">
                        <h3 class="ci-section-title">Company Details</h3>
                        <div class="ci-select">
                          <label class="form-label">Choose Company</label>
                          <select id="choose_company" name="company_id" class="form-select"> 
                            <option value="">Select Company</option>
                            <?php foreach($comp as $k):?>
                              <option value="<?=$k['company_id'] ?>"><?php echo  $k['name'] ?></option>
                            <?php endforeach;?>
                          </select>
                        </div>
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text" id="c_name" name="company_name" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Phone</label>
                                <input type="number" id="c_phone" name="company_phone" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company GST No</label>
                                <input type="text" id="c_gst" name="company_gst" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Email</label>
                                <input type="email" id="c_email" name="company_email" class="form-control">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Company Address</label>
                                <input type="text" id="c_address" name="company_address" class="form-control">
                            </div>

                        </div>

                        <hr class="ci-divider">

                        <h3 class="ci-section-title">Customer Details</h3>
                        <div class="ci-select">
                          <label class="form-label">Choose Client</label>
                          <select id="choose_clients" name="client_id" class="form-select"> 
                            <option value="">Select Client</option>
                            <?php foreach($userData as $k):?>
                              <option value="<?=$k['client_id'] ?>"><?php echo  $k['name'] ?></option>
                            <?php endforeach;?>
                          </select>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" id="name"  name="customer_name" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Customer Phone</label>
                                <input type="number" id="phone" name="customer_phone" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Customer Email</label>
                                <input type="email" id="email" name="customer_email" class="form-control">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Customer Address</label>
                                <input type="text" id="address" name="customer_address" class="form-control">
                            </div>

                        </div>

                        <hr class="ci-divider">

                        <div class="ci-items-header">
                            <h3>Invoice Items</h3>
                            <button id="add_btn" class="btn-add-item">+ Add Item</button>
                        </div>

                        <table class="table1">
                            <tr class="item">

                                <td class="col-md-3">
                                    <label class="form-label">Description</label>
                                    <input type="text" name="description[]" class="form-control">
                                </td>

                                <td class="col-md-2">
                                    <label class="form-label">HSN Code</label>
                                    <input type="text" name="hsn_code[]" class="form-control">
                                </td>

                                <td class="col-md-1">
                                    <label class="form-label">Qty</label>
                                    <input type="text" name="qty[]" class="form-control">
                                </td>

                                <td class="col-md-1">
                                    <label class="form-label">Unit</label>
                                    <input type="text" name="units[]" class="form-control">
                                </td>

                                <td class="col-md-2">
                                    <label class="form-label">Unit Price</label>
                                    <input type="text" name="unit_price[]" class="form-control">
                                </td>

                                <td class="col-md-1">
                                    <label class="form-label">CGST%</label>
                                    <input type="text" name="cgst[]" class="form-control">
                                </td>

                                <td class="col-md-1">
                                    <label class="form-label">SGST%</label>
                                    <input type="text" name="sgst[]" class="form-control">
                                </td>

                                <td class="text-center align-middle">
                                    <button class="btn-del-item delete mt-4" type="button">
                                        Del
                                    </button>
                                </td>

                            </tr>
                        </table>

                        <div class="text-center mt-4">
                            <button name="submit" class="btn-create-invoice">
                                Create Invoice
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            

            $('#choose_company').change(function(){
                let companyId = $(this).val();
                console.log(companyId)
                $.ajax({
                    type:'POST',
                    url: 'ajax.php',
                    data: {
                           companyId: companyId
                    },
                    success:function(result){
                        result = JSON.parse(result);    
                        console.log(result);    
                        $('#c_name').val(result.name);
                        $('#c_phone').val(result.phone);
                        $('#c_email').val(result.email);
                        $('#c_address').val(result.address);
                        $('#c_gst').val(result.gst);

                    }
                    
                })
            })

            $('#choose_clients').change(function(){
                let clientId = $(this).val();
                console.log(clientId)
                $.ajax({
                    type:'POST',
                    url: 'ajax.php',
                    data: {
                           clientId: clientId
                    },
                    success:function(result){
                        result = JSON.parse(result);    
                        console.log(result);    
                        $('#name').val(result.name);
                        $('#phone').val(result.phone);
                        $('#email').val(result.email);
                        $('#address').val(result.address);

                    }
                    
                })
            })

            $('#add_btn').click(function (e) {
                e.preventDefault();
                let cloneItem = $('.item:first').clone();
                cloneItem.find('input').val('');
                $('.table1').append(cloneItem);
            });

            $('body').on('click', '.delete', function () {
                if ($('.item').length > 1) {
                    $(this).parents('.item').remove();
                }
            }); 

        });
    </script>

</body>

</html>
