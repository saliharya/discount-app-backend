<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateDiscountRequest;
use App\Services\DiscountService;
use App\DTOs\DiscountDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class DiscountController extends Controller
{
    protected DiscountService $discountService;

    public function __construct(DiscountService $discountService)
    {
        $this->discountService = $discountService;
    }

    public function calculate(CalculateDiscountRequest $request): JsonResponse
    {
        $dto = new DiscountDTO(
            $request->input('total_sebelum_diskon'),
            $request->input('discounts')
        );

        $result = $this->discountService->calculate($dto);

        return response()->json($result);
    }
}
