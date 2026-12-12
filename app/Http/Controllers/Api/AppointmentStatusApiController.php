<?php
/*
 * Author: Tan Jia Xin
 * Module: Appointment Booking Management
 * Design Pattern: Adapter Pattern
 */
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentStatusApiController extends Controller
{
    public function status(Request $request)
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'lecturer') {
            return response()->json([
                'message' => 'Only lecturers can check appointment status.',
            ], 403);
        }

        $validated = $request->validate([
            'request_id' => 'required|uuid',
        ]);

        $appointments = Appointment::whereHas(
            'availabilitySlot',
            function ($query) use ($user) {
                $query->where('lecturer_id', $user->id);
            }
        )
            ->orderBy('id', 'asc')
            ->get();

        $records = $appointments->map(function ($appointment) {
            return [
                'appointment_id' => $appointment->id,
                'slot_id' => $appointment->availability_slot_id,
                'status' => $appointment->status,
            ];
        });

        return response()->json([
            'request_id' => $validated['request_id'],
            'status' => 'success',
            'timestamp' => now()->toIso8601String(),
            'data' => $records,
        ], 200);
    }
}