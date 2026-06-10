<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category')->where('is_active', true);

        // Filter kategori
        if ($request->category) {
            $query->whereHas('category', fn($q) =>
                $q->where('slug', $request->category)
            );
        }

        // Search
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort
        match($request->sort) {
            'price_asc'  => $query->orderBy('daily_price', 'asc'),
            'price_desc' => $query->orderBy('daily_price', 'desc'),
            'name'       => $query->orderBy('name', 'asc'),
            default      => $query->latest(),
        };

        $items      = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('items')->get();

        return view('catalog.index', compact('items', 'categories'));
    }

    public function show(string $slug)
    {
        $item = Item::with('category', 'reviews.user')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Ambil tanggal yang sudah terbooking
        $bookedDates = [];
        $item->bookingItems()
            ->whereHas('booking', fn($q) =>
                $q->whereIn('status', ['confirmed', 'active'])
            )
            ->with('booking')
            ->get()
            ->each(function ($bi) use (&$bookedDates) {
                $start = \Carbon\Carbon::parse($bi->booking->start_date);
                $end   = \Carbon\Carbon::parse($bi->booking->end_date);
                while ($start->lte($end)) {
                    $bookedDates[] = $start->format('Y-m-d');
                    $start->addDay();
                }
            });

        $bookedDates = array_unique($bookedDates);

        return view('catalog.show', compact('item', 'bookedDates'));
    }
}   
