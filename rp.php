<?php

require('razorpay/Razorpay.php');
use Razorpay\Api\Api;

// Initialize Razorpay with your key and secret
$api_key = 'rzp_test_SJcve6S4xEx1lX';
$api_secret = 'p3k1yejN9icD27eOQZFGC2dw';

$api = new Api($api_key, $api_secret);
// Create an order
$order = $api->order->create([
    'amount' => $amount, // amount in paise (100 paise = 1 rupee)
    'currency' => 'INR',
    'receipt' => 'order_receipt_'.rand(11111,99999)
]);
