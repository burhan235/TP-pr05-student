<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Service/CatalogService.php';
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function money(float $value): string { return number_format($value, 2, ',', ' '); }
$error = '';
$categoryId = null;
$products = $categories = [];
$average = null;
$active = 0;
try {
    $service = new CatalogService(__DIR__ . '/../data');
    $categories = $service->categories();
    $raw = $_GET['category'] ?? '';
    if ($raw !== '') {
        $candidate = is_string($raw) ? filter_var($raw, FILTER_VALIDATE_INT) : false;
        if ($candidate === false || !isset($categories[$candidate])) {
            $error = 'Неизвестная категория. Показаны все товары.';
        } else { $categoryId = $candidate; }
    }
    $products = $service->filterByCategory($categoryId);
    $average = $service->averagePrice($products);
    $active = $service->activeCount($products);
} catch (Throwable $exception) {
    $error = 'Не удалось загрузить каталог. Проверьте файлы данных.';
    error_log($exception->getMessage());
}
?>
<!doctype html>
<html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>ТРПО — Каталог товаров</title><link rel="stylesheet" href="styles.css"></head>
<body><header><div class="container header"><strong>ТРПО / Практика 05</strong><nav><a href="#catalog">Каталог</a><a href="#about">О проекте</a></nav></div></header>
<main class="container"><section class="intro"><p class="eyebrow">PHP · ООП · КЛАССЫ И ОБЪЕКТЫ</p><h1>Каталог товаров</h1><p>Объектная модель каталога на основе products.json и categories.json.</p></section>
<?php if ($error !== ''): ?><p class="notice" role="alert"><?= e($error) ?></p><?php endif; ?>
<section class="stats" aria-label="Показатели каталога"><article><span>Количество товаров</span><strong><?= count($products) ?></strong></article><article><span>Средняя цена</span><strong><?= $average === null ? '—' : e(money($average)) ?></strong></article><article><span>Активные товары</span><strong><?= $active ?></strong></article></section>
<section id="catalog" class="catalog"><aside class="panel"><h2>Категории</h2><form method="get"><label for="category">Фильтр по категории</label><select name="category" id="category"><option value="">Все категории</option><?php foreach ($categories as $id => $category): ?><option value="<?= $id ?>" <?= $categoryId === $id ? 'selected' : '' ?>><?= e($category->getName()) ?></option><?php endforeach; ?></select><button type="submit">Применить</button><a class="reset" href="./">Сбросить</a></form></aside>
<div><h2>Товары</h2><p class="muted">Показано: <?= count($products) ?></p><div class="cards"><?php foreach ($products as $product): ?><article class="card"><p class="eyebrow"><?= e($service->categoryName($product->getCategoryId())) ?></p><h3><?= e($product->getName()) ?></h3><p class="price"><?= e(money($product->getPrice())) ?></p><p class="muted">ID: <?= $product->getId() ?> · <?= e($product->statusLabel()) ?></p><p class="discount">Цена со скидкой 10%: <?= e(money($product->priceWithDiscount(10))) ?></p></article><?php endforeach; ?></div><?php if (!$products): ?><p class="panel">Нет товаров для отображения.</p><?php endif; ?></div></section>
<section class="panel about" id="about"><h2>О проекте</h2><p>Product хранит состояние товара, Category описывает категорию, CatalogService загружает объекты, фильтрует их и рассчитывает показатели. HTML формируется отдельно в index.php.</p><code>JSON → Product / Category → CatalogService → index.php</code></section></main><footer class="container">Практическая работа №5 · Технологии разработки программного обеспечения</footer></body></html>
