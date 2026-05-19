<?php
require_once "classes/database.php";
$obj = new Database;

if(isset($_POST['package_id'])){
    $subscription = $obj->createSubscription($_POST);
    $amount =$_POST['price']*100;
    //$_POST['amount']
    require_once "rp.php";
    $order_id = $order['id'];
    echo json_encode([$order_id]);
    exit;

}
if(isset($_POST['subscriber_id'])){
    $obj->updateStatus($_POST);
    exit;
}

if(isset($_POST['clientId'])){
    $rec = $obj->clientDetails($_POST['clientId']);
    // print_r($rec);
    echo json_encode($rec);
    exit;
}
if(isset($_POST['companyId'])){
    $rec = $obj->companyDetails($_POST['companyId']);
    echo json_encode($rec);
    exit;
}


$result = $obj->checkSubscriptionTime();

echo json_encode([
    'status' => $result['status']
]);


?>