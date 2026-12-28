<?php
declare(strict_types=1);
// Name: Ayizanga Maureen Anuwe
// Student ID: 22466726
// Question 2: Inheritance (Campus Shop Products)

require_once __DIR__ . '/Product.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Tecno Spark', 1500.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $item) {
    echo $item->getSummary() . PHP_EOL;
}

foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired? ' . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone instanceof Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
