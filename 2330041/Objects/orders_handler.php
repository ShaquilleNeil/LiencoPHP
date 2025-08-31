<?php
require_once __DIR__ . '/../PHPFunctions/DB-connection.php';
require_once 'orders.php';
require_once 'order.php';

// Make sure session is started
if (!isset($_SESSION)) session_start();

if (isset($_POST["O_id"])) {
    // Sanitize and get the O_id value from the POST request
    $orderId = htmlspecialchars($_POST['O_id']);
    
    // Create an instance of the order class and call the delete method
    $order = new order();
    $order->delete($orderId);  
    
   
} 

//receiving post from ajax to search for orders and display in a table
if (isset($_POST["SearchedOrderField"]) && isset($_SESSION['cid'])) {
    $searchedOrder = htmlspecialchars($_POST["SearchedOrderField"]);
    $cid = $_SESSION['cid'];

    $orders = new orders();
    $orders->searchByDate($cid, $searchedOrder);

}







?>
