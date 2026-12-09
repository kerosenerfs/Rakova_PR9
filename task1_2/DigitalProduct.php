<?php
require_once 'Product.php';

class DigitalProduct extends Product
{
    public function getDeliveryCost(): float
    {
        return 0;
    }

    public function getCategory(): string
    {
        return 'Цифровой товар';
    }
}