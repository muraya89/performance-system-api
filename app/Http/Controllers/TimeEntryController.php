<?php

namespace App\Http\Controllers;

use App\Models\TimeEntry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TimeEntryController extends Controller
{
    public function index(){
        $user = Auth::user();
        
        $entries = $user->timeEntries()
                    ->whereDate('created_at', now()->toDateString())
                    ->latest()
                    ->first();
        return response()->json(['success' => true, 'data' => $entries]);
    }

    public function userTimeEntries () {
         $user = Auth::user();
        
        $entries = $user->timeEntries()->get();
        return response()->json(['success' => true, 'data' => $entries]);
    }

    public function allUserTimeEntries () {
         $user = Auth::user();
        
        $entries = TimeEntry::whereDate('created_at', now()->toDateString())->get();
        return response()->json(['success' => true, 'data' => $entries]);
    }


    public function clockIn (Request $request) {
        $user = Auth::user();

        // Prevent multiple clock-ins without clock-out
        $lastEntry = TimeEntry::where('user_id', $user->id)
                        ->latest()
                        ->first();

        if ($lastEntry && !$lastEntry->clock_out) {
            return response()->json(['error' => 'You have already clocked in!'], 400);
        }

        $entry = TimeEntry::create([
            'user_id' => $user->id,
            'clock_in' => now(),
        ]);

        return response()->json(['success' => true, 'data' => $entry]);
    } 

    public function clockOut(Request $request)
    {
        $user = Auth::user();

        $lastEntry = TimeEntry::where('user_id', $user->id)
                        ->latest()
                        ->first();

        if (!$lastEntry || $lastEntry->clock_out) {
            return response()->json(['error' => 'You need to clock in first!'], 400);
        }

        $lastEntry->update([
            'clock_out' => now(),
        ]);

        return response()->json(['success' => true, 'data' => $lastEntry]);
    }
}