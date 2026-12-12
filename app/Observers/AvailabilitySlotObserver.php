<?php
/*
 * Author: Teoh Shen Nan
 * Module: Lecturer Availability Management
 */
namespace App\Observers;

use App\Models\AvailabilitySlot;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;


class AvailabilitySlotObserver implements ShouldHandleEventsAfterCommit
{

    public function created(AvailabilitySlot $availabilitySlot): void
    {
         Log::info('Consultation slot created.', [
        'slot_id' => $availabilitySlot->id,
        'lecturer_id' => $availabilitySlot->lecturer_id,
    ]);

    }

    public function updated(AvailabilitySlot $availabilitySlot): void
    {
         Log::info('Consultation slot updated.', [
        'slot_id' => $availabilitySlot->id,
        'lecturer_id' => $availabilitySlot->lecturer_id,
    ]);
    }


    public function deleted(AvailabilitySlot $availabilitySlot): void
    {
         Log::info('Consultation slot deleted.', [
        'slot_id' => $availabilitySlot->id,
        'lecturer_id' => $availabilitySlot->lecturer_id,
    ]);
    }


    public function restored(AvailabilitySlot $availabilitySlot): void
    {
         Log::info('Consultation slot restored.', [
        'slot_id' => $availabilitySlot->id,
        'lecturer_id' => $availabilitySlot->lecturer_id,
    ]);
    }


    public function forceDeleted(AvailabilitySlot $availabilitySlot): void
    {
            Log::info('Consultation slot force deleted.', [
            'slot_id' => $availabilitySlot->id,
            'lecturer_id' => $availabilitySlot->lecturer_id,
        ]);
    }
}
