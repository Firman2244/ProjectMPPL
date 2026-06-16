<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Notification;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        Reservation::where('status', 'awaiting_payment')
            ->where('created_at', '<=', now()->subMinutes(60))
            ->update(['status' => 'cancelled']);

        $reservations = Reservation::with(['user', 'items.menuItem'])
            ->orderByRaw("FIELD(status, 'pending_approval', 'awaiting_payment', 'paid', 'cancelled')")
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.dashboard', compact('reservations'));
    }

    public function show(string $id)
    {
        Reservation::where('status', 'awaiting_payment')
            ->where('created_at', '<=', now()->subMinutes(60))
            ->update(['status' => 'cancelled']);

        $reservation = Reservation::with(['user', 'items.menuItem'])->findOrFail($id);
        return view('admin.reservation_show', compact('reservation'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:paid,cancelled',
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => $validated['status']]);

        $isApproved = $validated['status'] === 'paid';

        Notification::create([
            'user_id' => $reservation->user_id,
            'type' => 'user',
            'title' => $isApproved ? 'Pembayaran Diverifikasi! 🎉' : 'Reservasi Dibatalkan 😔',
            'message' => $isApproved
                ? 'Pembayaran untuk reservasi (' . $id . ') telah kami terima. Reservasi Anda resmi disetujui.'
                : 'Mohon maaf, reservasi (' . $id . ') kami batalkan. Jika Anda sudah melakukan transfer, dana akan segera kami retur.',
            'action_url' => route('reservation.history'),
        ]);

        $msg = $isApproved ? 'Reservasi berhasil disetujui!' : 'Reservasi ditolak dan dibatalkan.';
        return redirect()->route('admin.dashboard')->with('success', $msg);
    }
}
