<!DOCTYPE html>
<html>
<head>
    <title>My Guitar Shop</title>
</head>
<body>
    <h1>My Guitar Shop</h1>
    <hr style="border: 2px solid black;">
    <h2 style="color: goldenrod;">Your Cart</h2>

    <?php if (empty($_SESSION['cart'])) : ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <form action="index.php" method="post">
            <input type="hidden" name="action" value="update">

            <table border="1" cellpadding="5" cellspacing="0">
                <tr>
                    <th>Item</th>
                    <th>Item Cost</th>
                    <th>Quantity</th>
                    <th>Item Total</th>
                </tr>
                <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>$<?php echo number_format($item['cost'], 2); ?></td>
                        <td>
                            <input type="text" name="newqty[<?php echo $key; ?>]" value="<?php echo $item['qty']; ?>">
                        </td>
                        <td>$<?php echo number_format($item['total'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p><b style="margin-left: 265px;">Subtotal:</b> $<?php echo number_format(get_subtotal(), 2); ?></p>

            <input style="margin-left: 325px;" type="submit" value="Update Cart">
        </form>
    <?php endif; ?>

    <p><a href="index.php?action=show_add_item">Add Item</a></p>
    <p><a href="index.php?action=empty_cart">Empty Cart</a></p>
</body>
</html>
