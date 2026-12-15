<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function index()
    {
        return view('company-admin.services.index');
    }
}
