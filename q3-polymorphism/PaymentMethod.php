<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 3 

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
