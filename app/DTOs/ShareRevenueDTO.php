<?php

namespace App\DTOs;

class ShareRevenueDTO
{
    public float $hargaSebelumMarkup;
    public float $markupPersen;
    public float $sharePersen;

    public function __construct(float $hargaSebelumMarkup, float $markupPersen, float $sharePersen)
    {
        $this->hargaSebelumMarkup = $hargaSebelumMarkup;
        $this->markupPersen = $markupPersen;
        $this->sharePersen = $sharePersen;
    }
}
