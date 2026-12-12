<?php
/*
 * Author: Teoh Shen Nan
 * Module: Lecturer Availability Management
 */
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AvailabilitySlot;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Services\AppointmentStatusApiClient;
use Throwable;
class AvailabilitySlotController extends Controller
{
    public function create()
    {
        if (Auth::user()->role !== 'lecturer') {
            abort(403, 'Unauthorized action.');
        }

        return view('availability.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'lecturer') {
            abort(403, 'Unauthorized action.');
        }

        $validatedData = $request->validate([
            'consultation_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
        ]);

        $datetime = Carbon::parse(
            $validatedData['consultation_date'] . ' ' . $validatedData['start_time']
        );

        if ($datetime->isPast()) {
            return back()->withErrors([
                'start_time' => 'The consultation start time must be in the future.',
            ])->withInput();
        }

        return DB::transaction(function () use ($validatedData) {

            User::where('id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $overlap = AvailabilitySlot::where('lecturer_id', Auth::id())
                ->where('consultation_date', $validatedData['consultation_date'])
                ->where('start_time', '<', $validatedData['end_time'])
                ->where('end_time', '>', $validatedData['start_time'])
                ->exists();


            if ($overlap) {
                return back()->withErrors([
                    'start_time' => 'The consultation slot overlaps with an existing slot.',
                ])->withInput();
            }

            $slot = new AvailabilitySlot();
            $slot->fill($validatedData);
            $slot->lecturer_id = Auth::id();
            $slot->save();


            return redirect()->route('dashboard')
                ->with('success', 'Availability slot created successfully.');
        });
    }

   public function index(AppointmentStatusApiClient $apiClient)
{
    if (Auth::user()->role !== 'lecturer') {
        abort(403, 'Unauthorized action.');
    }

    $slots = AvailabilitySlot::where('lecturer_id', Auth::id())
        ->orderBy('consultation_date', 'asc')
        ->orderBy('start_time', 'asc')
        ->get();

    $bookingStatuses = [];
    $apiError = null;

    $newToken = Auth::user()->createToken(
        'lecturer-status',
        ['*'],
        now()->addMinutes(5)
    );

    try {
        $response = $apiClient->fetchStatuses(
            $newToken->plainTextToken
        );

        foreach ($response['data'] as $record) {

            $slotId = $record['slot_id'];

            if (($bookingStatuses[$slotId] ?? null) !== 'booked') {
                $bookingStatuses[$slotId] = $record['status'];
            }
        }

    } catch (Throwable $e) {

        report($e);

        $apiError = 'Unable to retrieve appointment status from the API.';

    } finally {

        $newToken->accessToken->delete();
    }

    return view('availability.index', compact(
        'slots',
        'bookingStatuses',
        'apiError'
    ));
}
    public function edit($id)
{
    if (Auth::user()->role !== 'lecturer') {
        abort(403, 'Unauthorized action.');
    }

    $slot = AvailabilitySlot::where('lecturer_id', Auth::id())
        ->where('id', $id)
        ->firstOrFail();

    if ($slot->status !== 'available') {
        abort(403, 'This slot cannot be edited.');
    }

    return view('availability.edit', compact('slot'));
}
public function update(Request $request, $id)
{
    if (Auth::user()->role !== 'lecturer') {
        abort(403, 'Unauthorized action.');
    }

    $validatedData = $request->validate([
        'consultation_date' => 'required|date|after_or_equal:today',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
        'location' => 'required|string|max:255',
    ]);

    $datetime = Carbon::parse(
        $validatedData['consultation_date'] . ' ' .
        $validatedData['start_time']
    );

    if ($datetime->isPast()) {
        return back()->withErrors([
            'start_time' => 'The consultation start time must be in the future.',
        ])->withInput();
    }

    return DB::transaction(function () use ($validatedData, $id) {

        User::where('id', Auth::id())
            ->lockForUpdate()
            ->firstOrFail();

        $slot = AvailabilitySlot::where('lecturer_id', Auth::id())
            ->where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($slot->status !== 'available') {
            abort(403, 'This slot cannot be edited.');
        }

        $overlap = AvailabilitySlot::where('lecturer_id', Auth::id())
            ->where('consultation_date', $validatedData['consultation_date'])
            ->where('start_time', '<', $validatedData['end_time'])
            ->where('end_time', '>', $validatedData['start_time'])
            ->where('id', '!=', $id)
            ->exists();

        if ($overlap) {
            return back()->withErrors([
                'start_time' => 'The consultation slot overlaps with an existing slot.',
            ])->withInput();
        }

        $slot->fill($validatedData);
        $slot->save();

        return redirect()->route('availability.index')
            ->with('success', 'Availability slot updated successfully.');
    });
}

public function destroy($id)
{
    if (Auth::user()->role !== 'lecturer') {
        abort(403, 'Unauthorized action.');
    }

    return DB::transaction(function () use ($id) {

        User::where('id', Auth::id())
            ->lockForUpdate()
            ->firstOrFail();

        $slot = AvailabilitySlot::where('lecturer_id', Auth::id())
            ->where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($slot->status !== 'available') {
            abort(403, 'This slot cannot be deleted.');
        }

        if (DB::table('appointments')
    ->where('availability_slot_id', $slot->id)
    ->exists()) {

    return redirect()->route('availability.index')
        ->with('error', 'This consultation slot cannot be deleted because it has appointment history.');
}
$slot->delete();

        return redirect()->route('availability.index')
            ->with('success', 'Availability slot deleted successfully.');
    });
}
}