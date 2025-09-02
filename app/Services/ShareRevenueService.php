<?php

namespace App\Services;

use App\DTOs\ShareRevenueDTO;

class ShareRevenueService
{
    public function calculate(ShareRevenueDTO $dto): array
    {
        $hargaSetelahMarkup = $dto->hargaSebelumMarkup * (1 + $dto->markupPersen / 100);
        $shareUntukOjol = $hargaSetelahMarkup * ($dto->sharePersen / 100);
        $netUntukResto = $hargaSetelahMarkup - $shareUntukOjol;

        return [
            'net_untuk_resto' => round($netUntukResto, 2),
            'share_untuk_ojol' => round($shareUntukOjol, 2),
        ];
    }
}
