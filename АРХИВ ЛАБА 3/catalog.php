<?php
// Задание 5: Фильтрация товаров через GET

$products = [
    ['name' => 'Смартфон', 'category' => 'электроника', 'price' => 25000],
    ['name' => 'Наушники', 'category' => 'аксессуары', 'price' => 3500],
    ['name' => 'Книга "Мастер и Маргарита"', 'category' => 'книги', 'price' => 850],
    ['name' => 'Чехол для телефона', 'category' => 'аксессуары', 'price' => 1200],
    ['name' => 'Планшет', 'category' => 'электроника', 'price' => 18000],
    ['name' => 'Книга "1984"', 'category' => 'книги', 'price' => 750],
    ['name' => 'Зарядное устройство', 'category' => 'аксессуары', 'price' => 2100],
];

$min = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (int)$_GET['min_price'] : null;
$max = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (int)$_GET['max_price'] : null;
$cat = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null;

$filtered = [];
foreach ($products as $p) {
    if ($min !== null && $p['price'] < $min) continue;
    if ($max !== null && $p['price'] > $max) continue;
    if ($cat !== null && $p['category'] !== $cat) continue;
    $filtered[] = $p;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Каталог товаров</title>
</head>
<body>

<h2>Каталог товаров</h2>

<form method="GET">
    Цена от: <input type="text" name="min_price" value="<?php echo $_GET['min_price'] ?? ''; ?>">
    до: <input type="text" name="max_price" value="<?php echo $_GET['max_price'] ?? ''; ?>">
    Категория:
    <select name="category">
        <option value="">Все</option>
        <option value="электроника">Электроника</option>
        <option value="книги">Книги</option>
        <option value="аксессуары">Аксессуары</option>
    </select>
    <input type="submit" value="Фильтр">
</form>

<p>
    <a href="?min_price=2000">Товары дороже 2000</a> |
    <a href="?category=электроника">Электроника</a> |
    <a href="?">Сбросить фильтр</a>
</p>

<?php if (count($filtered) > 0): ?>
    <table border="1" cellpadding="5">
        <tr><th>Название</th><th>Категория</th><th>Цена (руб.)</th></tr>
        <?php foreach ($filtered as $p): ?>
        <tr>
            <td><?php echo $p['name']; ?></td>
            <td><?php echo $p['category']; ?></td>
            <td><?php echo $p['price']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p style="color: red; font-weight: bold;">❌ Ничего не найдено. Попробуйте изменить параметры фильтра.</p>
<?php endif; ?>

</body>
</html>