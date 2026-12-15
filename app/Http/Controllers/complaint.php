<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class complaint extends Controller
{
    public function complaintlogin()
    {
        return view('complaintLogin');
    }

    public function index()
    {
        return view('theme.index');
    }
}

