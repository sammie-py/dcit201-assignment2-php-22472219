<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 4 

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
