<?php
trait DiscountableTrait
{
    protected float $discountPercent = 0;

    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException(
                "Скидка должна быть от 0 до 90, получено $percent"
            );
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            "Скидка %.0f%%: %.2f руб. → %.2f руб.",
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(private float $basePrice) {}

    public function getBasePrice(): float { return $this->basePrice; }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(
        private float $monthlyPrice,
        private int $months
    ) {}

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

$course = new Course(5000);
$course->setDiscount(15);
echo "Курс: " . $course->getDiscountInfo() . "\n";

$subscription = new Subscription(500, 12);
$subscription->setDiscount(20);
echo "Подписка: " . $subscription->getDiscountInfo() . "\n";

try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo "Исключение: " . $e->getMessage() . "\n";
}

echo "\nCourse использует трейты: ";
print_r(class_uses(Course::class));
echo "Subscription использует трейты: ";
print_r(class_uses(Subscription::class));