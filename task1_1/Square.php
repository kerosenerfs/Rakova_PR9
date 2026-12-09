<?php
require_once 'Figure.php';

class Square extends Figure
{
    public function __construct(
        private float $side
    ) {}

    public function area(): float
    {
        return $this->side ** 2;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}