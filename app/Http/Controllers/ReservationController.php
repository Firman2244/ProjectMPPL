<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function create()
    {
        $menus = MenuItem::all();
        return view('reservation.create', compact('menus'));
    }

    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'required',
            'guests' => 'required|integer|min:1',
            'duration' => 'required|string',
            'floor' => 'required|string',
            'seating' => 'nullable|string',
            'occasion' => 'nullable|string',
            'items' => 'required|array',
        ]);

        $reservationId = 'LGC-' . mt_rand(1000, 9999);
        $totalPrice = 0;

        $reservation = Reservation::create([
            'id' => $reservationId,
            'user_id' => Auth::id(),
            'customer_name' => Auth::user()->name,
            'date' => $validated['date'],
            'time' => $validated['time'],
            'guests' => $validated['guests'],
            'duration' => $validated['duration'],
            'floor' => $validated['floor'],
            'seating' => $validated['seating'] ?? null,
            'occasion' => $validated['occasion'] ?? null,
            'status' => 'awaiting_payment',
            'total' => 0,
        ]);

        foreach ($validated['items'] as $item) {
            $menu = MenuItem::findOrFail($item['id']);
            $subtotal = $menu->price * $item['quantity'];
            $totalPrice += $subtotal;

            ReservationItem::create([
                'reservation_id' => $reservationId,
                'menu_item_id' => $menu->id,
                'quantity' => $item['quantity'],
            ]);
        }

        $reservation->update(['total' => $totalPrice]);

        Notification::create([
            'user_id' => null,
            'type' => 'admin',
            'title' => 'Request Reservasi Baru',
            'message' => Auth::user()->name . ' membuat reservasi meja (' . $reservationId . ') dan sedang menunggu pembayaran.',
        ]);

        return redirect()->route('reservation.payment', $reservation->id);
    }

    public function history()
    {
        Reservation::where('status', 'awaiting_payment')
            ->where('created_at', '<=', now()->subMinutes(60))
            ->update(['status' => 'cancelled']);

        $reservations = Reservation::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transaction.history', compact('reservations'));
    }

    public function payment(string $id)
    {
        Reservation::where('status', 'awaiting_payment')
            ->where('created_at', '<=', now()->subMinutes(60))
            ->update(['status' => 'cancelled']);

        $reservation = Reservation::with('items.menuItem')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('transaction.show', compact('reservation'));
    }

    public function processPayment(Request $request, string $id)
    {
        $reservation = Reservation::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'payment_receipt' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($request->hasFile('payment_receipt')) {
            $file = $request->file('payment_receipt');
            $filename = 'receipt_' . time() . '_' . $reservation->id . '.' . $file->extension();
            $file->move(public_path('uploads/receipts'), $filename);

            $reservation->payment_receipt = $filename;
            $reservation->status = 'pending_approval';
            $reservation->save();

            Notification::create([
                'user_id' => null,
                'type' => 'admin',
                'title' => 'Bukti Pembayaran Diunggah',
                'message' => 'Pelanggan ' . Auth::user()->name . ' mengunggah bukti pembayaran untuk reservasi ' . $id . '. Segera verifikasi.',
            ]);
        }

        return redirect()->route('reservation.history')->with('success', 'Bukti pembayaran berhasil dikirim!');
    }
}
