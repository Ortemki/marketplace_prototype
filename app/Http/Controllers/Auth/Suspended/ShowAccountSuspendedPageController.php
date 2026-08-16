<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth\Suspended;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ShowAccountSuspendedPageController extends Controller
{
    public function __invoke(): View
    {
        return view('auth.suspended');
    }
}
