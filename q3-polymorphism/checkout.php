<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 3 

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf('Amount: GHS %.2f | %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount, $method->getName(), $fee, $amount + $fee);
}
