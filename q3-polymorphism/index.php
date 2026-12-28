<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 3 

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0240000000'),
    new CardPayment('0000000000002247'),
    new CashPayment(),
    new BankTransfer('GCB Bank')
];
$amount = 200.0;
$totalFees = 0.0;
echo 'DCIT 201 study materials checkout at Legon' . PHP_EOL;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}
printf("Total fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '2441234567');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}
