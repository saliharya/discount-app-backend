<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateShareRequest;
use App\Services\ShareRevenueService;
use App\DTOs\ShareRevenueDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class ShareRevenueController extends Controller
{
    protected ShareRevenueService $shareRevenueService;

    public function __construct(ShareRevenueService $shareRevenueService)
    {
        $this->shareRevenueService = $shareRevenueService;
    }

    public function calculate(CalculateShareRequest $request): JsonResponse
    {
        $dto = new ShareRevenueDTO(
            $request->input('harga_sebelum_markup'),
            $request->input('markup_persen'),
            $request->input('share_persen')
        );

        $result = $this->shareRevenueService->calculate($dto);

        return response()->json($result);
    }
}
