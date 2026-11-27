<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class LoginSelectController extends Controller
{
    public function __invoke(): View
    {
        return view('auth.login-select');
    }
}
