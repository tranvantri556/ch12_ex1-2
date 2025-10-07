<!DOCTYPE html>
<html>
<head>
    <title>My Guitar Shop</title>
</head>
<body>
    <h1>My Guitar Shop</h1>
    <hr style="border: 2px solid black;">
    <h2 style="color: goldenrod;">Add Item</h2>

    <form action="index.php" method="post">
        <input type="hidden" name="action" value="add">

        <label style="margin-left: 19px;">Name:</label>
        <select name="productkey">
            <?php
            $products = get_products();
            foreach ($products as $key => $item) {
                $cost = number_format($item['cost'], 2);
                echo "<option value='$key'>{$item['name']} \${$cost}</option>";
            }
            ?>
        </select><br><br>

        <label>Quantity:</label>
        <select name="number">
            <?php
            for ($i = 1; $i <= 100; $i++) {
                echo "<option value='$i'>$i</option>";
            }
            ?>
        </select>
        <br><br>
        <input style="margin-left: 65px;" type="submit" value="Add Item">
    </form>

    <p><a href="index.php?action=show_cart">View Cart</a></p>
</body>
</html>
