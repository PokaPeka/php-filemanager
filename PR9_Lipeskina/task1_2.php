<?php
declare(strict_types=1);

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float  $price
    ) {}

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }

    public function getTitle(): string   { return $this->title; }
    public function getPrice(): float    { return $this->price; }
}

class Book extends Product
{
    public function getCategory(): string { return 'Книги'; }

    public function getDeliveryCost(): float
    {
        return $this->price >= 1000 ? 0.0 : 300.0;
    }
}

class Appliance extends Product
{
    public function getCategory(): string { return 'Бытовая техника'; }

    public function getDeliveryCost(): float
    {
        return max($this->price * 0.05, 500.0);
    }
}

class DigitalProduct extends Product
{
    public function getCategory(): string { return 'Цифровой товар'; }

    public function getDeliveryCost(): float { return 0.0; }
}

function printCart(array $products): void
{
    $total = 0.0;
    foreach ($products as $p) {
        $delivery = $p->getDeliveryCost();
        $totalP   = $p->getTotalPrice();
        $total   += $totalP;

        echo sprintf(
            "%-25s | Категория: %-18s | Цена: %8.2f | Доставка: %7.2f | Итого: %8.2f\n",
            $p->getTitle(),
            $p->getCategory(),
            $p->getPrice(),
            $delivery,
            $totalP
        );
    }
    echo "-----------------------------\n";
    echo "Общая сумма корзины: " . number_format($total, 2, '.', ' ') . " руб.\n";
}

$cart = [
    new Book('Война и мир', 800),
    new Appliance('Холодильник', 45000),
    new DigitalProduct('Лицензия Windows', 12000),
];

printCart($cart);