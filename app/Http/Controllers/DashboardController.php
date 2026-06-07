<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\umkmModel; 

class DashboardController extends Controller
{
    public function index()
    {
        
        $umkms = umkmModel::all();

        
        return view('dashboard', compact('umkms'));
    }
}
