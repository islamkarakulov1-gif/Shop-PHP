<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if ($_POST) {
        $cena = $_POST ['cena'];
        $skidka = $_POST ['skidka'];
        $cena2 = $_POST ['cenaa'];
        $skidka2 = $_POST ['skidkaa'];
        $okon1 = $skidka / 100;
        $okon2 = $skidka2 / 100;
        $deska = 1 - $okon1;
        $deska2 = 1 - $okon2;
        $cenafinal = $cena * $deska;
        $cenafinal2 = $cena2 * $deska2;
        $result = $cenafinal <=> $cenafinal2;
    
    if ($result === -1) {
        $text = "Второй магазин выгоднее";   
    }
    elseif ($result === 1) {
        $text = "Первый магазин выгоднее";
    }
    else {
        $text = "цены одинаковые";
    }
}
    ?>
    <form method="POST" action="">
        <input type="number" name="cena" placeholder="Изначальная цена первого магазина" required>
        <input type="number" name="skidka" placeholder="скидка первого магазина" required>
        <input type="number" name="cenaa" placeholder="Изначальная цена второго магазина" required>
        <input type="number" name="skidkaa" placeholder="скидка второго магазина" required>
        <button type="sumbit">Сравнить</button>
    </form>
    <div>
    <?php  if (isset($result)):?>
    <p><span class="sum">Что выгоднее:<?= $text  ?></span></p>
    <?php endif;?>
</div>
</body>
</html>