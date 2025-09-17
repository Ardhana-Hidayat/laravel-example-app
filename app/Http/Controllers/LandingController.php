<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    public function landing()
    {
        $data = [
            'message' => 'Selamat Datang!'
        ];

        return view('landing', $data);
    }
}