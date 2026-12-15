<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Http\Controllers\Controller;

class TechnicianController extends Controller
{
    public function index()
    {
        return view('company-admin.technicians.index');
    }
}
