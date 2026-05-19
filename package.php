<?php
require_once "classes/database.php";

$obj = new Database;
$rec = $obj->getData();
if(!isset($_SESSION['user_id'])){
    header("location:log.php");
    exit;
}


$userDetails = $obj->displayClients($_POST);

$_SESSION['name'];
$_SESSION['email'];
$_SESSION['user_id'];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <title>Choose Plan | InvoGen</title>

    <style>
        *{box-sizing:border-box}
        html,body{min-height:100%}
        body{margin:0;padding:40px 20px;font-family:'Inter',sans-serif;background:#f8f9ff}

        .pricing-content{position:relative;z-index:1}
        .pricing-title{font-weight:800;font-size:36px;color:#1e293b;margin-bottom:8px}
        .pricing-subtitle{color:#64748b;font-size:16px;margin-bottom:40px}

        .single-pricing{
            background:#fff;
            border:1px solid #e2e8f0;
            padding:44px 28px;
            border-radius:20px;
            position:relative;
            box-shadow:0 4px 16px rgba(0,0,0,.06);
            transition:all .25s ease;
            min-height:400px;
            display:flex;flex-direction:column;justify-content:space-between;
            color:#333;
        }
        .single-pricing:hover{
            box-shadow:0 12px 32px rgba(0,0,0,.08);
            transform:translateY(-6px);
            border-color:#c7d2fe;
        }
        .price-head h2{font-weight:700;font-size:24px;color:#1e293b}
        .price-head span{display:inline-block;background:#4f46e5;width:6px;height:6px;border-radius:50%;margin:10px 2px 16px}
        .price{font-size:48px;font-weight:800;margin:10px 0;color:#1e293b}

        .single-pricing ul{list-style:none;padding:0;margin:20px 0}
        .single-pricing ul li{line-height:36px;font-size:15px;color:#64748b}

        .single-pricing a{
            border:1.5px solid #4f46e5;color:#4f46e5;
            border-radius:12px;padding:12px 36px;
            text-decoration:none;transition:all .2s ease;
            font-weight:600;font-size:14px;
            display:inline-block;text-align:center;
        }
        .single-pricing a:hover{background:#4f46e5;color:#fff;border-color:#4f46e5}

        /* Highlighted plan */
        .single-pricing-white{background:#eef2ff;border-color:#a5b4fc;transform:scale(1.03)}
        .single-pricing-white:hover{transform:scale(1.03) translateY(-6px)}
        .single-pricing-white a{background:#4f46e5;color:#fff;border-color:#4f46e5}

        /* Best value label */
        .price-label{
            position:absolute;top:0;right:20px;
            background:#f59e0b;color:#fff;
            font-size:12px;font-weight:700;
            padding:6px 16px;border-radius:0 0 10px 10px;
            letter-spacing:.5px;text-transform:uppercase;
        }
    </style>
</head>

<body>

<section id="pricing" class="pricing-content">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="pricing-title">Choose Your Plan</h1>
            <p class="pricing-subtitle">Select the perfect plan for your invoicing needs</p>
        </div>

        <div class="row text-center justify-content-center g-4">

            <?php
            $i = 0;
            foreach ($rec as $k):
                $i++;
                $class = '';
                if ($i == 3) {
                    $class = 'single-pricing-white';
                }
            ?>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="single-pricing <?php echo $class; ?>">

                    <?php if ($i == 3): ?>  
                        <span class="price-label">Best Value</span>
                    <?php endif; ?>

                    <div>
                        <div class="price-head">
                            <h2><?php echo $k['name']; ?></h2>
                            <span></span><span></span><span></span><span></span><span></span><span></span>
                        </div>

                        <h1 class="price">&#8377;<?php echo $k['price']; ?></h1>

                        <ul>
                            <li><?php echo $k['invoices']; ?> Invoices Per Month</li>
                        </ul>
                    </div>

                    <a class="btn1" type="submit" data-id="<?=($k['sub_id'])?>" data-price="<?=($k['price'])?>" href="javascript:void(0)" name="getStart">Get Started</a>

                </div>
            </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>
 <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    $(document).ready(function(){
        $('.btn1').click(function(e){
           
         
            let price1 = $(this).data('id');
            console.log(price1)
            let price = $(this).data('price');
            if(price != 0){
                $.ajax({
                    type: 'POST',
                    url: 'ajax.php',
                    data: {
                        package_id: price1,
                        price: price
                    
                    },
                    success: function(result){
                        let orderDetails = JSON.parse(result);
                        var options = {
                            "key": "rzp_test_SJcve6S4xEx1lX", // Enter the Key ID generated from the Dashboard
                            "amount": "50000", // Amount is in currency subunits.
                            "currency": "INR",
                            "name": "Acme Corp", //your business name
                            "description": "Test Transaction",
                            "image": "https://example.com/your_logo",
                            "order_id": orderDetails[0], //This is a sample Order ID. Pass the `id` obtained in the response of Step 1
                            "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information, especially their phone number
                                "name": "Gaurav Kumar", //your customer's name
                                "email": "gaurav.kumar@example.com", 
                                "contact": "+919876543210"  //Provide the customer's phone number for better conversion rates 
                            },
                            "notes": {
                                "address": "Razorpay Corporate Office"
                            },
                            "theme": {
                                "color": "#3399cc"
                            }
                        };
                        var rzp1 = new Razorpay(options);
                        rzp1.on('payment.success', function(response){
                                // alert('success');
                                console.log(response);
                                setTimeout(() => {
                                    
                                    alert("Do you want to continue")
                                    $.ajax({
                                        type: 'POST',
                                        url: 'ajax.php',
                                        data: {
                                            subscriber_id: price1,
                                        },
                                        success: function(result){
                                            window.location.href="index.php";
                                            // console.log(result);
                                        }
                                    })

                                }, 8000);
                        

                        })

                        rzp1.on('payment.failed', function (response){
                                alert(response.error.code);
                        });

                        rzp1.open();
                    }
                })
                
                e.preventDefault();
                        
            }    
            else{
                if(confirm("Do you want to continue")){
                        $.ajax({
                            type: 'POST',
                            url: 'ajax.php',
                            data: {
                                package_id: price1,
                            },
                            success: function(result){
                                window.location.href="index.php";
                                // console.log(result);
                            }
                        })
                }
               
            }            

            
        })
    })
</script>

</body>
</html>
