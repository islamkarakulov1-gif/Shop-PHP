<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
echo "<table border='10' style='width: 30%; border-collapse: collapse;'>";
echo "<tr style='background-color: #4CAF50; color: white;'>";
echo "<th style='padding: px;'>Кол-во</th>";
echo "<th style='padding: px;'>Цена без скидки</th>";
echo "<th style='padding: px;'>Скидка</th>";
echo "<th style='padding: px;'>Цена со скидкой</th>";
echo "</tr>";

for ($quantity = 1; $quantity <= 100; $quantity++) {
       $base_price = $quantity * 250;
    if ($quantity >= 100) {
        $discount = 7;
        $discount_multiplier = 0.93;
    } elseif ($quantity >= 50) {
        $discount = 5;
        $discount_multiplier = 0.95;
    } elseif ($quantity >= 10) {
        $discount = 3;
        $discount_multiplier = 0.97;
    } else {
        $discount = 0;
        $discount_multiplier = 1.00;
    }
    
    $final_price = $base_price * $discount_multiplier;
    echo "<tr>";
    echo "<td style='padding: 8px; text-align: center;'>$quantity шт</td>";
    echo "<td style='padding: 8px;'>" . number_format($base_price, 2) . " руб</td>";
    echo "<td style='padding: 8px; color: green;'>$discount%</td>";
    echo "<td style='padding: 8px; font-weight: bold;'>" . number_format($final_price, 2) . " руб</td>";
    echo "</tr>";
}
echo "</table>";
?>
    <form method="POST" action="">
 <table>
    <tr>
        <th></th>
        <td></td>
        <td></td>
        <td></td>
    </tr>
 </table>
</form>
</body>
</html>