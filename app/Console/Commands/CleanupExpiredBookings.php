<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class CleanupExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:cleanup {--keep-days=0 : Keep approved bookings for N days after their booking_date (0 = delete immediately)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete approved bookings whose booking end time has passed.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $keepDays = (int) $this->option('keep-days');
        $now = Carbon::now();
        $cutoffDateTime = $now->copy()->subDays($keepDays);

        // Fetch all approved bookings and check real-time datetime
        $bookings = Booking::where('status', 'approved')->get();

        $deletedCount = 0;
        foreach ($bookings as $b) {
            // Combine booking_date + end_time to get full datetime
            $bookingEnd = Carbon::parse($b->booking_date->toDateString() . ' ' . $b->end_time);

            // Delete if booking end datetime is before cutoff
            if ($bookingEnd < $cutoffDateTime) {
                $b->delete();
                $deletedCount++;
            }
        }

        $this->info("Deleted {$deletedCount} expired approved booking(s).");

        return 0;
    }
}
