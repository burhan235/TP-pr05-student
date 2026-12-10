<?php
declare(strict_types=1);
require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/Category.php';
final class CatalogService
{
    private array $products = [];
    private array $categories = [];
    public function __construct(string $directory)
    {
        foreach ($this->readJson($directory . '/categories.json') as $row) {
            $category = new Category($row['id'], $row['name']);
            $this->categories[$category->getId()] = $category;
        }
        foreach ($this->readJson($directory . '/products.json') as $row) {
            $product = new Product($row['id'], $row['name'], $row['price'], $row['category_id'], $row['active'] ?? null);
            if (!isset($this->categories[$product->getCategoryId()])) throw new InvalidArgumentException('Неизвестная категория товара');
            $this->products[] = $product;
        }
    }
    private function readJson(string $path): array
    {
        if (!is_readable($path)) throw new RuntimeException('Файл данных недоступен');
        $json = file_get_contents($path);
        if ($json === false) throw new RuntimeException('Ошибка чтения данных');
        $rows = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($rows) || !array_is_list($rows)) throw new RuntimeException('Ожидался список записей');
        return $rows;
    }
    public function categories(): array { return $this->categories; }
    public function categoryName(int $id): string { return isset($this->categories[$id]) ? $this->categories[$id]->getName() : 'Не указана'; }
    public function filterByCategory(?int $id = null): array
    {
        return $id === null ? $this->products : array_values(array_filter($this->products, fn(Product $p): bool => $p->belongsTo($id)));
    }
    public function averagePrice(array $products): ?float
    {
        return count($products) ? array_sum(array_map(fn(Product $p): float => $p->getPrice(), $products)) / count($products) : null;
    }
    public function activeCount(array $products): int { return count(array_filter($products, fn(Product $p): bool => $p->isActive())); }
}
