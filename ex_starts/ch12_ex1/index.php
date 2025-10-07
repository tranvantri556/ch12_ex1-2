<?php
session_start();

require_once('cart.php');
require_once('product.php');

// Lấy action
$action = filter_input(INPUT_POST, 'action');
if ($action === NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action === NULL) {
        $action = 'show_add_item';
    }
}

switch ($action) {
    case 'show_add_item':
        include('add_item_view.php');
        break;

    case 'add':
        $product_key = filter_input(INPUT_POST, 'productkey');
        $quantity = filter_input(INPUT_POST, 'number', FILTER_VALIDATE_INT);

        add_item($product_key, $quantity);
        include('cart_view.php');
        break;

    case 'update':
        $new_qty_list = filter_input(INPUT_POST, 'newqty', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
        foreach ($new_qty_list as $key => $qty) {
            update_item($key, $qty);
        }
        include('cart_view.php');
        break;

    case 'show_cart':
        include('cart_view.php');
        break;

    case 'empty_cart':
        unset($_SESSION['cart']);
        include('cart_view.php');
        break;
}