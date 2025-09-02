<?php

namespace App\Services;

use App\DTOs\DiscountDTO;

class DiscountService
{
    public function calculate(DiscountDTO $dto): array
    {
        $totalAwal = $dto->total;
        $totalSetelahDiskon = $totalAwal;

        foreach ($dto->discounts as $diskon) {
            $totalSetelahDiskon -= ($diskon / 100) * $totalSetelahDiskon;
        }

        $totalDiskon = $totalAwal - $totalSetelahDiskon;

        return [
            'total_diskon' => round($totalDiskon),
            'total_harga_setelah_diskon' => round($totalSetelahDiskon),
        ];
    }
}
