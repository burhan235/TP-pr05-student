<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Service/CatalogService.php';
function check(bool $condition, string $label): void {
    if (!$condition) { fwrite(STDERR, "FAIL: $label\n"); exit(1); }
    echo "PASS: $label\n";
}
$s = new CatalogService(__DIR__ . '/../data');
$all = $s->filterByCategory();
check(count($all) === 12, '12 products');
foreach ([1,2,3] as $id) check(count($s->filterByCategory($id)) === 4, "Category $id: 4 products");
check(abs($s->averagePrice($all) - 1192.75) < 0.00001, 'Average price 1192.75');
check($s->activeCount($all) === 10, '10 active products');
check($s->filterByCategory(999) === [] && $s->averagePrice([]) === null, 'Empty result');
check((new Product(1,'Test',100,1))->statusLabel() === 'Не указан', 'Optional active value');
check((new Product(1,'Test',100,1,true))->priceWithDiscount(10) === 90.0, 'Discount calculation');
try { new Product(1,'Test',-1,1); check(false,'Invalid constructor'); } catch (InvalidArgumentException $e) { check(true,'Invalid constructor rejected'); }
echo "All tests passed.\n";
