<?php
/*
 * Author: Tan Jia Xin
 * Module: Appointment Booking Management
 * Design Pattern: Adapter Pattern
 */
namespace App\Http\Controllers;

use App\Contracts\AvailabilityProviderInterface;
use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class AppointmentController extends Controller
{
    public function __construct(
        private readonly AvailabilityProviderInterface $availabilityProvider
    ) {}

    public function index(Request $request)
    {
        $user = $this->authorizeStudent();

        $newToken = $user->createToken(
            'appointment-index',
            ['*'],
            now()->addMinutes(5)
        );

        try {
            $slots = $this->availabilityProvider
                ->getAvailableSlots($newToken->plainTextToken);

        } catch (ConnectionException $e) {
            report($e);

            return redirect()
                ->route('dashboard')
                ->with('error', 'Unable to connect to the availability service.');

        } catch (RequestException $e) {
            report($e);

            return redirect()
                ->route('dashboard')
                ->with('error', 'Failed to retrieve available slots.');

        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('dashboard')
                ->with('error', 'An unexpected error occurred.');

        } finally {
            $newToken->accessToken->delete();
        }

        return view('appointments.index', compact('slots'));
    }

    public function create(Request $request)
    {
        $this->authorizeStudent();

        $validated = $request->validate([
            'slot_id' => 'required|integer|exists:availability_slots,id',
        ]);

        $slot = AvailabilitySlot::findOrFail($validated['slot_id']);

        if ($slot->status !== 'available' || $this->isSlotInPast($slot)) {
            return redirect()
                ->route('appointments.index')
                ->with('error', 'This consultation slot is no longer available.');
        }

        return view('appointments.create', compact('slot'));
    }

    public function store(Request $request)
    {
        $user = $this->authorizeStudent();

        $validated = $request->validate([
            'slot_id' => 'required|integer|exists:availability_slots,id',
            'purpose' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($validated, $user) {

            $slot = AvailabilitySlot::whereKey($validated['slot_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($slot->status !== 'available') {
                throw ValidationException::withMessages([
                    'slot_id' => 'This consultation slot has already been booked.',
                ]);
            }

            if ($this->isSlotInPast($slot)) {
                throw ValidationException::withMessages([
                    'slot_id' => 'You cannot book a past consultation slot.',
                ]);
            }

            $appointment = new Appointment();
            $appointment->student_id = $user->id;
            $appointment->availability_slot_id = $slot->id;
            $appointment->purpose = $validated['purpose'];
            $appointment->status = 'booked';
            $appointment->save();

            $slot->status = 'booked';
            $slot->save();
        });

        return redirect()
            ->route('appointments.history')
            ->with('success', 'Appointment booked successfully.');
    }

    public function history()
    {
        $user = $this->authorizeStudent();

        $appointments = Appointment::with('availabilitySlot.lecturer')
            ->where('student_id', $user->id)
            ->latest('id')
            ->get();

        return view('appointments.history', compact('appointments'));
    }

    public function cancel(Request $request, int $id)
    {
        $user = $this->authorizeStudent();

        $appointment = Appointment::where('student_id', $user->id)
            ->findOrFail($id);

        $slotId = $appointment->availability_slot_id;

        try {
            DB::transaction(function () use ($id, $user, $slotId) {

                $slot = AvailabilitySlot::whereKey($slotId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedAppointment = Appointment::whereKey($id)
                    ->where('student_id', $user->id)
                    ->where('availability_slot_id', $slotId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedAppointment->status !== 'booked') {
                    throw ValidationException::withMessages([
                        'appointment' => 'Only booked appointments can be cancelled.',
                    ]);
                }

                if ($this->isSlotInPast($slot)) {
                    throw ValidationException::withMessages([
                        'appointment' => 'Past appointments cannot be cancelled.',
                    ]);
                }

                $lockedAppointment->status = 'cancelled';
                $lockedAppointment->save();

                $slot->status = 'available';
                $slot->save();
            });

        } catch (ValidationException $e) {
            return redirect()
                ->route('appointments.history')
                ->with('error', $e->validator->errors()->first());
        }

        return redirect()
            ->route('appointments.history')
            ->with('success', 'Appointment cancelled successfully.');
    }

    public function edit(int $id)
    {
        $user = $this->authorizeStudent();

        $appointment = Appointment::with('availabilitySlot.lecturer')
            ->where('student_id', $user->id)
            ->findOrFail($id);

        if ($appointment->status !== 'booked') {
            return redirect()
                ->route('appointments.history')
                ->with('error', 'Only booked appointments can be edited.');
        }

        if (
            ! $appointment->availabilitySlot ||
            $this->isSlotInPast($appointment->availabilitySlot)
        ) {
            return redirect()
                ->route('appointments.history')
                ->with('error', 'This appointment cannot be edited.');
        }

        return view('appointments.edit', compact('appointment'));
    }

    public function update(Request $request, int $id)
    {
        $user = $this->authorizeStudent();

        $validated = $request->validate([
            'purpose' => 'required|string|max:1000',
        ]);

        $appointment = Appointment::where('student_id', $user->id)
            ->findOrFail($id);

        $slotId = $appointment->availability_slot_id;

        try {
            DB::transaction(function () use ($id, $user, $validated, $slotId) {

                $slot = AvailabilitySlot::whereKey($slotId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedAppointment = Appointment::whereKey($id)
                    ->where('student_id', $user->id)
                    ->where('availability_slot_id', $slotId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedAppointment->status !== 'booked') {
                    throw ValidationException::withMessages([
                        'purpose' => 'Only booked appointments can be updated.',
                    ]);
                }

                if ($this->isSlotInPast($slot)) {
                    throw ValidationException::withMessages([
                        'purpose' => 'Past appointments cannot be updated.',
                    ]);
                }

                $lockedAppointment->purpose = $validated['purpose'];
                $lockedAppointment->save();
            });

        } catch (ValidationException $e) {
            return redirect()
                ->route('appointments.history')
                ->with('error', $e->validator->errors()->first());
        }

        return redirect()
            ->route('appointments.history')
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(int $id)
    {
        $user = $this->authorizeStudent();

        try {
            DB::transaction(function () use ($id, $user) {

                $appointment = Appointment::whereKey($id)
                    ->where('student_id', $user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($appointment->status !== 'cancelled') {
                    throw ValidationException::withMessages([
                        'appointment' => 'Only cancelled appointments can be deleted.',
                    ]);
                }

                $appointment->delete();
            });

        } catch (ValidationException $e) {
            return redirect()
                ->route('appointments.history')
                ->with('error', $e->validator->errors()->first());
        }

        return redirect()
            ->route('appointments.history')
            ->with('success', 'Appointment removed from history.');
    }

    private function authorizeStudent()
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'student') {
            abort(403, 'Only students can access consultation booking.');
        }

        return $user;
    }

    private function isSlotInPast(AvailabilitySlot $slot): bool
    {
        $date = Carbon::parse($slot->consultation_date)
            ->format('Y-m-d');

        $startTime = trim((string) $slot->start_time);

        $slotStart = Carbon::parse("{$date} {$startTime}");

        return $slotStart->lte(now());
    }
}