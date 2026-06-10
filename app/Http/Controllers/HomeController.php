<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $featuredItems    = Item::with('category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $featuredPackages = Package::with('items')
            ->where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('featuredItems', 'featuredPackages'));
    }
}
