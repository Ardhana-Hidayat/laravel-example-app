<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
    {
        $data = ['message' => 'Hello World!'];
        return view('hello', $data);
    }
}
