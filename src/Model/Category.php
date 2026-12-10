<?php
declare(strict_types=1);
final class Category
{
    public function __construct(private int $id, private string $name)
    {
        if ($id <= 0 || trim($name) === '') throw new InvalidArgumentException('Некорректная категория');
    }
    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
}
