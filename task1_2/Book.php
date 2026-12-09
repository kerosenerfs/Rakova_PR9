<?php
require_once 'Product.php';

class Book extends Product
{
    public function getDeliveryCost(): float
    {
        return $this->price >= 1000 ? 0 : 300;
    }

    public function getCategory(): string
    {
        return 'Книги';
    }
}