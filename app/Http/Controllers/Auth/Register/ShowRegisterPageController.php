<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth\Register;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ShowRegisterPageController extends Controller
{
    public function __invoke(): View
    {
        return view('auth.show', ['mode' => 'register']);
    }
}
