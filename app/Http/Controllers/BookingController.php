    <?php

    namespace App\Http\Controllers;

    use App\Models\Booking;
    use App\Models\BookingItem;
    use App\Models\Item;
    use App\Models\Package;
    use App\Models\Voucher;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;
    use App\Services\MidtransService;

    class BookingController extends Controller
    {
        // Halaman checkout (dari cart atau direct)
        public function checkout(Request $request)
        {
            $cartItems = [];
            $subtotal  = 0;

            if ($request->from === 'cart') {
                // PATH A — dari keranjang
                $cart = session('cart', []);
                if (empty($cart)) {
                    return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
                }
                foreach ($cart as $item) {
                    $cartItems[] = $item;
                    $subtotal   += $item['subtotal'];
                }
            } else {
                // PATH B — direct checkout
                $request->validate([
                    'type'       => 'required|in:item,package',
                    'id'         => 'required|integer',
                    'start_date' => 'required|date',
                    'end_date'   => 'required|date',
                    'quantity'   => 'required|integer|min:1',
                ]);

                if ($request->type === 'item') {
                    $product = Item::findOrFail($request->id);
                } else {
                    $product = Package::findOrFail($request->id);
                }

                $days     = \Carbon\Carbon::parse($request->start_date)
                                ->diffInDays(\Carbon\Carbon::parse($request->end_date));
                $sub      = $product->daily_price * $days * $request->quantity;
                $subtotal = $sub;

                $cartItems[] = [
                    'type'        => $request->type,
                    'product_id'  => $product->id,
                    'name'        => $product->name,
                    'image'       => $product->image,
                    'daily_price' => $product->daily_price,
                    'quantity'    => $request->quantity,
                    'start_date'  => $request->start_date,
                    'end_date'    => $request->end_date,
                    'days'        => $days,
                    'subtotal'    => $sub,
                ];

                // Simpan ke session untuk dipakai di store()
                session(['direct_checkout' => $cartItems[0]]);
            }

            $deposit    = (int) ceil($subtotal * 0.5);
            $grandTotal = $subtotal + $deposit;

            return view('checkout.index', compact('cartItems', 'subtotal', 'deposit', 'grandTotal'));
        }

        // Proses simpan booking
       public function store(Request $request)
{
    $request->validate([
        'guarantee_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'notes'          => 'nullable|string',
        'voucher_code'   => 'nullable|string',
    ]);

    $isCart    = $request->from === 'cart';
    $cartItems = $isCart ? session('cart', []) : [session('direct_checkout')];

    if (empty($cartItems)) {
        return redirect()->route('home')
            ->with('error', 'Sesi checkout sudah habis.');
    }

    $subtotal = collect($cartItems)->sum('subtotal');

    $discountAmount = 0;
    $voucherId = null;

    if ($request->voucher_code) {
        $voucher = Voucher::where('code', strtoupper($request->voucher_code))->first();

        if ($voucher && $voucher->isValid($subtotal)) {
            $discountAmount = $voucher->calculateDiscount($subtotal);
            $voucherId = $voucher->id;
        } else {
            return back()
                ->with('error', 'Voucher tidak valid atau sudah kadaluarsa.')
                ->withInput();
        }
    }

    $subtotalAfterDiscount = $subtotal - $discountAmount;
    $deposit = (int) ceil($subtotalAfterDiscount * 0.5);
    $grandTotal = $subtotalAfterDiscount + $deposit;

    $guaranteePath = $request->file('guarantee_file')
        ->store('guarantees', 'public');

    DB::beginTransaction();

    try {

        $firstItem = is_array($cartItems)
            ? array_values($cartItems)[0]
            : $cartItems[0];

        $booking = Booking::create([
            'user_id'         => Auth::id(),
            'voucher_id'      => $voucherId,
            'type'            => $firstItem['type'],
            'start_date'      => $firstItem['start_date'],
            'end_date'        => $firstItem['end_date'],
            'total_days'      => $firstItem['days'],
            'subtotal'        => $subtotal,
            'discount_amount' => $discountAmount,
            'deposit_amount'  => $deposit,
            'grand_total'     => $grandTotal,
            'status'          => 'pending_payment',
            'payment_status'  => 'unpaid',
            'guarantee_file'  => $guaranteePath,
            'notes'           => $request->notes,
        ]);

        foreach ($cartItems as $item) {
            BookingItem::create([
                'booking_id'  => $booking->id,
                'item_id'     => $item['type'] === 'item'
                    ? $item['product_id']
                    : null,

                'package_id'  => $item['type'] === 'package'
                    ? $item['product_id']
                    : null,

                'quantity'    => $item['quantity'],
                'daily_price' => $item['daily_price'],
                'subtotal'    => $item['subtotal'],
            ]);
        }

        if ($voucherId) {
            Voucher::find($voucherId)->increment('used_count');
        }

        DB::commit();

        if ($isCart) {
            session()->forget('cart');
        } else {
            session()->forget('direct_checkout');
        }

        try {

            $midtrans = new MidtransService();

            $snapToken = $midtrans->createSnapToken($booking);

            $booking->update([
                'midtrans_snap_token' => $snapToken,
                'midtrans_order_id'   => $booking->booking_code,
            ]);

        } catch (\Exception $e) {

            return redirect()
                ->route('bookings.show', $booking->booking_code)
                ->with(
                    'error',
                    'Booking berhasil tetapi gagal membuat token pembayaran.'
                );
        }

        return redirect()
            ->route('bookings.pay', $booking->booking_code)
            ->with(
                'success',
                'Booking berhasil! Silakan selesaikan pembayaran.'
            );

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with(
            'error',
            'Terjadi kesalahan: ' . $e->getMessage()
        );
    }
}

                // Simpan booking items
                foreach ($cartItems as $item) {
                    BookingItem::create([
                        'booking_id'  => $booking->id,
                        'item_id'     => $item['type'] === 'item' ? $item['product_id'] : null,
                        'package_id'  => $item['type'] === 'package' ? $item['product_id'] : null,
                        'quantity'    => $item['quantity'],
                        'daily_price' => $item['daily_price'],
                        'subtotal'    => $item['subtotal'],
                    ]);
                }

                // Increment used_count voucher
                if ($voucherId) {
                    Voucher::find($voucherId)->increment('used_count');
                }

                DB::commit();

                // Bersihkan session
                if ($isCart) {
                    session()->forget('cart');
                } else {
                    session()->forget('direct_checkout');
                }

                return redirect()->route('bookings.show', $booking->booking_code)
                    ->with('success', 'Booking berhasil! Silakan selesaikan pembayaran.');

            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        // Daftar booking milik user
        public function index()
        {
            $bookings = Booking::with('bookingItems')
                ->where('user_id', Auth::id())
                ->latest()
                ->paginate(10);

            return view('bookings.index', compact('bookings'));
        }

        // Detail booking
        public function show(string $code)
        {
            $booking = Booking::with('bookingItems.item', 'bookingItems.package', 'returnItem', 'voucher')
                ->where('booking_code', $code)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            return view('bookings.show', compact('booking'));
        }

        public function pay(string $code)
{
    $booking = Booking::with([
            'bookingItems.item',
            'bookingItems.package',
            'user',
        ])
        ->where('booking_code', $code)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    if ($booking->status !== 'pending_payment') {
        return redirect()
            ->route('bookings.show', $code)
            ->with(
                'error',
                'Booking ini tidak memerlukan pembayaran.'
            );
    }

    if (!$booking->midtrans_snap_token) {

        try {

            $midtrans = new MidtransService();

            $snapToken = $midtrans->createSnapToken($booking);

            $booking->update([
                'midtrans_snap_token' => $snapToken,
                'midtrans_order_id'   => $booking->booking_code,
            ]);

        } catch (\Exception $e) {

            return redirect()
                ->route('bookings.show', $code)
                ->with(
                    'error',
                    'Gagal membuka halaman pembayaran.'
                );
        }
    }

    return view('bookings.pay', compact('booking'));
}
    }
