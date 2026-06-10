<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('items')
            ->where('is_active', true)
            ->paginate(9);

        return view('packages.index', compact('packages'));
    }

    public function show(string $slug)
    {
        $package = Package::with('items.category', 'reviews.user')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Ambil tanggal yang sudah terbooking
        $bookedDates = [];
        $package->bookingItems()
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

        return view('packages.show', compact('package', 'bookedDates'));
    }
}
