<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth\Login;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ShowLoginPageController extends Controller
{
    public function __invoke(): View
    {
        return view('auth.show', ['mode' => 'login']);
    }
}
