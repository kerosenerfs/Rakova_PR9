<?php
require_once 'Square.php';
require_once 'Triangle.php';
require_once 'Circle.php';

$figures = [
    new Square(5),
    new Triangle(3, 4, 5),
    new Circle(4),
    new Square(2),
    new Circle(1)
];

usort($figures, [Figure::class, 'compareByArea']);

foreach ($figures as $figure) {
    echo $figure->info() . PHP_EOL;
}

// new Figure(); 
// Fatal error: Cannot instantiate abstract class Figure
// Абстрактный класс — это шаблон, у него есть нереализованные методы, поэтому создать его объект бессмысленно.