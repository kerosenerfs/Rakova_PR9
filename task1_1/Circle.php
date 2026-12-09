<?php
require_once 'Figure.php';

class Circle extends Figure
{
    public function __construct(
        private float $radius
    ) {}

    public function area(): float
    {
        return pi() * $this->radius ** 2;
    }

    public function perimeter(): float
    {
        return 2 * pi() * $this->radius;
    }
}