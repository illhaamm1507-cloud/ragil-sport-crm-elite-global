<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $promos = DB::table('promos')->whereDate('valid_until', '>=', now()->toDateString())->get();
        $featuredProducts = Product::with('category')->where('is_active', true)->take(3)->get();

        return view('home', compact('promos', 'featuredProducts'));
    }
}
