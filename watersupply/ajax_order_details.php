<?php
include "conn.php";

$order_id = $_GET['order_id'] ?? 0;

$response = [
    'products' => [],
    'total_amount' => 0,
    'paid_amount' => 0,
    'pending_amount' => 0,
    'returned_bottles' => 0
];

if($order_id){

    // Get order info
    $order_res = mysqli_query($conn, 
        "SELECT customer_id, total_amount, pending_amount, 
                total_amount - pending_amount AS paid_amount 
         FROM orders 
         WHERE id='$order_id'"
    );

    $order = mysqli_fetch_assoc($order_res);
    $customer_id = $order['customer_id'];

    $response['total_amount'] = $order['total_amount'];
    $response['paid_amount'] = $order['paid_amount'];
    $response['pending_amount'] = $order['pending_amount'];

    // GET RETURNED BOTTLES (19 Litre)
    $ret_res = mysqli_query($conn, "
        SELECT SUM(bottles_returned) AS returned 
        FROM bottle_returns 
        WHERE customer_id='$customer_id'
    ");

    $returned = mysqli_fetch_assoc($ret_res)['returned'];
    $response['returned_bottles'] = $returned ? $returned : 0;

    // Get products
    $products_res = mysqli_query($conn, "
        SELECT p.name, c.name AS category, oi.quantity
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        JOIN categories c ON p.category_id = c.id
        WHERE oi.order_id='$order_id'
    ");

    while($p = mysqli_fetch_assoc($products_res)){
        $response['products'][] = $p;
    }
}

echo json_encode($response);
