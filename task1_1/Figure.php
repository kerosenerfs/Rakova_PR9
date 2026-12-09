<?php
abstract class Figure
{
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string
    {
        return sprintf(
            "%s: S = %.2f, P = %.2f",
            static::class,
            $this->area(),
            $this->perimeter()
        );
    }

    public static function compareByArea(Figure $a, Figure $b): int
    {
        if ($a->area() < $b->area()) return -1;
        if ($a->area() > $b->area()) return 1;
        return 0;
    }
}