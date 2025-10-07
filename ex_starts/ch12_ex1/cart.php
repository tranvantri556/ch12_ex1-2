<?php
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

function add_item($key, $quantity) {
    $products = get_products();

    if ($quantity < 1) return;

    if (isset($_SESSION['cart'][$key])) {
        $quantity += $_SESSION['cart'][$key]['qty'];
        update_item($key, $quantity);
        return;
    }

    $cost = $products[$key]['cost'];
    $total = $cost * $quantity;
    $_SESSION['cart'][$key] = array(
        'name' => $products[$key]['name'],
        'cost' => $cost,
        'qty' => $quantity,
        'total' => $total
    );
}

function update_item($key, $quantity) {
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$key]);
    } else {
        $_SESSION['cart'][$key]['qty'] = $quantity;
        $total = $_SESSION['cart'][$key]['cost'] * $_SESSION['cart'][$key]['qty'];
        $_SESSION['cart'][$key]['total'] = $total;
    }
}

function get_subtotal() {
    $subtotal = 0;
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['total'];
    }
    return $subtotal;
}