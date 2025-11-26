<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Middleware sudah di-handle di routes/web.php

    /**
     * Display admin dashboard.
     */
    public function dashboard(Request $request)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $displayDate = Carbon::createFromDate($year, $month, 1);
        $today = now()->toDateString();

        $startOfMonth = $displayDate->copy()->startOfMonth();
        $endOfMonth = $displayDate->copy()->endOfMonth();
        $calendarStart = $startOfMonth->copy()->startOfWeek();
        $calendarEnd = $endOfMonth->copy()->endOfWeek();
        $calendarDays = collect(CarbonPeriod::create($calendarStart, $calendarEnd))->values();

        $pendingBookings = Booking::where('status', 'pending')
            ->with(['user', 'room'])
            ->latest()
            ->paginate(10);

        $activeBookings = Booking::where('status', 'approved')
            ->where('booking_date', '>=', now()->toDateString())
            ->where(function ($query) {
                $query->where('booking_date', '=', now()->toDateString())
                    ->orWhere(function ($sub) {
                        $sub->where('booking_date', '>', now()->toDateString());
                    });
            })
            ->with(['user', 'room'])
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();

        $roomsWithBookings = $activeBookings->filter(function ($booking) {
            return !$booking->isExpired();
        })->groupBy(function ($booking) {
            return $booking->booking_date->toDateString(); // Group by date first
        })->map(function ($dateGroup) {
            return $dateGroup->groupBy('room_id')->map(function ($roomGroup) {
                return [
                    'room' => $roomGroup->first()->room,
                    'bookings' => $roomGroup,
                    'count' => $roomGroup->count(),
                ];
            });
        });

        $calendarBookings = Booking::where('status', 'approved')
            ->whereBetween('booking_date', [$startOfMonth, $endOfMonth])
            ->with(['room', 'user'])
            ->get()
            ->groupBy(fn ($booking) => $booking->booking_date->format('Y-m-d'));

        $expiredBookings = Booking::where(function ($query) {
            $query->whereRaw('DATE(booking_date) < ?', [now()->toDateString()])
                ->orWhere(function ($sub) {
                    $sub->whereRaw('DATE(booking_date) = ?', [now()->toDateString()])
                        ->whereRaw('TIME(end_time) < ?', [now()->format('H:i:s')]);
                });
        })
        ->with(['room', 'user'])
        ->orderByDesc('booking_date')
        ->orderByDesc('end_time')
        ->limit(8)
        ->get();

        $totalRooms = Room::count();
        $activeRooms = Room::where('is_active', true)->count();
        $totalBookings = Booking::count();
        $pendingCount = Booking::where('status', 'pending')->count();

        return view('admin.dashboard', [
            'pendingBookings' => $pendingBookings,
            'roomsWithBookings' => $roomsWithBookings,
            'calendarBookings' => $calendarBookings,
            'calendarDays' => $calendarDays,
            'displayDate' => $displayDate,
            'today' => $today,
            'month' => $month,
            'year' => $year,
            'activeBookings' => $activeBookings,
            'expiredBookings' => $expiredBookings,
            'totalRooms' => $totalRooms,
            'activeRooms' => $activeRooms,
            'totalBookings' => $totalBookings,
            'pendingCount' => $pendingCount,
        ]);
    }

    /**
     * Approve a booking.
     */
    public function approveBooking(Booking $booking)
    {
        $this->authorize('approve', $booking);
        
        $booking->update([
            'status' => 'approved',
            'admin_notes' => request('admin_notes')
        ]);

        // Refresh activeBookings and calendarBookings
        $activeBookings = Booking::where('status', 'approved')
            ->where(function ($query) {
                $query->where('booking_date', '>', now()->toDateString())
                    ->orWhere(function ($sub) {
                        $sub->where('booking_date', now()->toDateString())
                            ->where('end_time', '>=', now()->format('H:i:s'));
                    });
            })
            ->with(['user', 'room'])
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();

        $calendarBookings = Booking::where('status', 'approved')
            ->whereBetween('booking_date', [now()->startOfMonth(), now()->endOfMonth()])
            ->with(['room', 'user'])
            ->get()
            ->groupBy(fn ($booking) => $booking->booking_date->format('Y-m-d'));

        return redirect()->route('admin.dashboard', [
            'activeBookings' => $activeBookings,
            'calendarBookings' => $calendarBookings
        ])
        ->with('success', 'Pemesanan berhasil disetujui.');
    }

    /**
     * Reject a booking.
     */
    public function rejectBooking(Booking $booking)
    {
        $this->authorize('reject', $booking);
        
        $booking->update([
            'status' => 'rejected',
            'admin_notes' => request('admin_notes')
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pemesanan ditolak.');
    }

    /**
     * Show all bookings for admin.
     */
    public function bookings()
    {
        $bookings = Booking::with(['user', 'room'])
            ->latest()
            ->paginate(20);

        return view('admin.bookings', compact('bookings'));
    }
}
