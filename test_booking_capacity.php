<?php

use App\Models\Guide;
use App\Models\Caretaker;
use App\Models\Message;
use Carbon\Carbon;

// Test the showBooking logic
$caretaker = Caretaker::with('guides')->first();
if ($caretaker && $caretaker->guides->count() > 0) {
    echo "Caretaker: " . $caretaker->name . "\n";
    echo "Guides count: " . $caretaker->guides->count() . "\n";
    
    // Get the first guide
    $guide = $caretaker->guides->first();
    echo "Guide: " . $guide->name . "\n";
    
    // Count bookings for this guide on today's date
    $today = Carbon::today()->toDateString();
    $bookingCount = Message::where('caretaker_id', $caretaker->id)
        ->where('guide_id', $guide->id)
        ->whereDate('visit_date', $today)
        ->count();
    
    echo "Bookings for $today: " . $bookingCount . "\n";
    echo "Capacity: 10\n";
    echo "Available: " . (10 - $bookingCount) . "\n";
    
    if ($bookingCount >= 10) {
        echo "Status: FULLY BOOKED\n";
    } else if ($bookingCount >= 8) {
        echo "Status: Almost Full\n";
    } else {
        echo "Status: Available\n";
    }
}
?>
