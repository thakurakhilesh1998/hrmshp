<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CaptchaController extends Controller
{
    public static function generate()
    {
        $a = rand(1,9);
        $b = rand(1,9);
        Session::put('captcha_answer', $a + $b);
        return "$a + $b = ?";
    }
}
