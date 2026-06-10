<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Package;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart  = session('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['subtotal'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'type'       => 'required|in:item,package',
            'id'         => 'required|integer',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
            'quantity'   => 'required|integer|min:1',
        ]);

        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate   = \Carbon\Carbon::parse($request->end_date);
        $days      = $startDate->diffInDays($endDate);

        if ($request->type === 'item') {
            $product = Item::findOrFail($request->id);

            // Cek ketersediaan
            if (!$product->isAvailable($request->start_date, $request->end_date, $request->quantity)) {
                return back()->with('error', 'Stok tidak tersedia pada tanggal tersebut!');
            }
        } else {
            $product = Package::findOrFail($request->id);

            if (!$product->isAvailable($request->start_date, $request->end_date, $request->quantity)) {
                return back()->with('error', 'Paket tidak tersedia pada tanggal tersebut!');
            }
        }

        $subtotal = $product->daily_price * $days * $request->quantity;

        $cartKey = $request->type . '_' . $request->id . '_' . $request->start_date . '_' . $request->end_date;

        $cart = session('cart', []);
        $cart[$cartKey] = [
            'key'        => $cartKey,
            'type'       => $request->type,
            'product_id' => $product->id,
            'name'       => $product->name,
            'image'      => $product->image,
            'daily_price'=> $product->daily_price,
            'quantity'   => $request->quantity,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'days'       => $days,
            'subtotal'   => $subtotal,
        ];

        session(['cart' => $cart]);

        return back()->with('success', $product->name . ' berhasil ditambahkan ke keranjang!');
    }

    public function remove(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
