<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Http\Controllers\Controller;

class ComplaintController extends Controller
{
    public function index()
    {
        return view('company-admin.complaints.index');
    }
}
