<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
{
    $products = Product::latest()->get(); // fetch all products
    return view('user.dashboard', compact('products'));
}


  
}
