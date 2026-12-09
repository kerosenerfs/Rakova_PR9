<?php
require_once 'Book.php';
require_once 'Appliance.php';
require_once 'DigitalProduct.php';

function printCart(array $products): void
{
    $total = 0;
    foreach ($products as $product) {
        $delivery = $product->getDeliveryCost();
        $totalPrice = $product->getTotalPrice();
        $total += $totalPrice;
        printf(
            "- %s [%s]: %.2f руб. + доставка %.2f руб. = %.2f руб.\n",
            $product->getTitle(),
            $product->getCategory(),
            $product->getPrice(),
            $delivery,
            $totalPrice
        );
    }
    echo "Итого: $total руб.\n";
}

$cart = [
    new Book('Приют грез', 1200),
    new Appliance('Чайник', 3500),
    new DigitalProduct('Электронная книга', 450)
];

printCart($cart);