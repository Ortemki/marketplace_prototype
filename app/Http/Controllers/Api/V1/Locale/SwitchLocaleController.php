<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Locale;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Locale\SwitchLocaleRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class SwitchLocaleController extends Controller
{
    public function __invoke(SwitchLocaleRequest $request): JsonResponse
    {
        $locale = $request->getLocale();

        $request->session()->put('locale', $locale);
        Cookie::queue('locale', $locale, 60 * 24 * 365);
        App::setLocale($locale);

        return new JsonResponse([
            'locale' => $locale,
        ]);
    }
}
