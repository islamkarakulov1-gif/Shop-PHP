<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    echo "<table>";
    echo "<tr>";
    echo "<th>Кол-во</th>";
    echo "<th>Базовая цена</th>";
    echo "<th>Скидка</th>";
    echo "<th>Итоговая цена</th>";
    echo "<th>Экономия</th>";
    echo "<th>Цена за штуку</th>";
    echo "</tr>";

    $kolvo = 5;
    $base_price_numb = 250;
    while ($kolvo <=100) {
        $base_price = $kolvo * $base_price_numb;
        $discount_percent = $kolvo / 5;
        $discount_multi = 1 - ($discount_percent / 100);
        $final_price = $base_price * $discount_multi;
        $economy = $base_price - $final_price;
        $price_per_unit = $final_price / $kolvo;
    echo "<tr>";
    echo "<td>$kolvo</td>";
    echo "<td>$base_price</td>";
    echo "<td>$discount_percent</td>";
    echo "<td>$final_price</td>";
    echo "<td>$economy</td>";
    echo "<td>$base_price_numb</td>";
    echo "</tr>";
    $kolvo += 5;
    }
    echo "</table>"
    
    
    ?>
</body>
</html>