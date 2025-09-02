<?php

namespace App\DTOs;

class DiscountDTO
{
    public float $total;
    public array $discounts;

    public function __construct(float $total, array $discounts)
    {
        $this->total = $total;
        $this->discounts = array_map(fn($d) => floatval($d['diskon']), $discounts);
    }
}
