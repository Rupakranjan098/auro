<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;

class AdminReservationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $date = $request->query('date');

        $query = Reservation::query();

        if ($status) {
            $query->where('status', $status);
        }

        if ($date) {
            $query->whereDate('reservation_date', $date);
        }

        $reservations = $query->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations', 'status', 'date'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $reservation = Reservation::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $reservation->status = $validated['status'];
        if (isset($validated['admin_notes'])) {
            $reservation->admin_notes = $validated['admin_notes'];
        }
        $reservation->save();

        AdminAuditLog::record('updated_reservation_status', 'reservations', [
            'reference' => $reservation->booking_reference,
            'status' => $reservation->status,
        ]);

        return redirect()->back()->with('success', "Reservation {$reservation->booking_reference} updated.");
    }
}

