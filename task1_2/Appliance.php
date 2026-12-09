<?php
require_once 'Product.php';

class Appliance extends Product
{
    public function getDeliveryCost(): float
    {
        $cost = $this->price * 0.05;
        return max($cost, 500);
    }

    public function getCategory(): string
    {
        return 'Бытовая техника';
    }
}