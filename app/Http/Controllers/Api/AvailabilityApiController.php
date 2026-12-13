<?php
/*
 * Author: Teoh Shen Nan
 * Module: Lecturer Availability Management
 */
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AvailabilitySlot;

class AvailabilityApiController extends Controller
{
    public function available(Request $request)
{
    $request->validate([
    'request_id' => 'required|uuid',
]);
$now = now();

$today = $now->toDateString();
$currentTime = $now->format('H:i:s');

$records = AvailabilitySlot::with('lecturer:id,name')
    ->where('status', 'available')
    ->where(function ($query) use ($today, $currentTime) {
        $query->whereDate('consultation_date', '>', $today)
            ->orWhere(function ($query) use ($today, $currentTime) {
                $query->whereDate('consultation_date', '=', $today)
                    ->whereTime('start_time', '>', $currentTime);
            });
    })
    ->orderBy('consultation_date', 'asc')
    ->orderBy('start_time', 'asc')
    ->get();

    return response()->json([
    'request_id' => $request->input('request_id'),
    'status' => 'success',
    'timestamp' => now()->toIso8601String(),
    'data' => $records,
], 200);
}
}
