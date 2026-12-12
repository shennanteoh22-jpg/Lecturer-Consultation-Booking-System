<?php
/*
 * Author: Tan Jia Xin
 * Module: Appointment Booking Management
 * Design Pattern: Adapter Pattern
 */
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'purpose',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function availabilitySlot()
    {
        return $this->belongsTo(
            AvailabilitySlot::class,
            'availability_slot_id'
        );
    }
}