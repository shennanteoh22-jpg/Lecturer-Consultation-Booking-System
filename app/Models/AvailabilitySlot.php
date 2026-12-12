<?php
/*
 * Author: Teoh Shen Nan
 * Module: Lecturer Availability Management
 */
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailabilitySlot extends Model
{
    protected $fillable = [
    'consultation_date',
    'start_time',
    'end_time',
    'location',

];
public function lecturer()
{
    return $this->belongsTo(User::class, 'lecturer_id');
}
}
