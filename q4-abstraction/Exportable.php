<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 4 

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
