<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 2 

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';
$yoghurt = new FoodItem('FanYogo Strawberry', 5, 'FD-001', '2026-12-27');
$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-002', '2027-03-31');
$powerBank = new ElectronicItem('UG Campus Shop Power Bank', 180, 'EL-001', 6);
$phone = new SmartPhone('Samsung Galaxy A16', 1800, 'PH-001', 12, 128);

foreach ([$yoghurt, $rice, $powerBank, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}
echo 'Expiry check on ' . $today . PHP_EOL;
echo 'FanYogo expired: ' . ($yoghurt->isExpired($today) ? 'true' : 'false') . PHP_EOL;
echo 'Jasmine Rice expired: ' . ($rice->isExpired($today) ? 'true' : 'false') . PHP_EOL;

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;
printf("Current phone price: GHS %.2f\n", $phone->getPrice());
echo 'Phone SKU: ' . $phone->getSku() . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo 'SmartPhone parent: ' . get_parent_class($phone) . PHP_EOL;
echo 'ElectronicItem parent: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
