<?php
/*
 * Author: Tan Jia Xin
 * Module: Appointment Booking Management
 * Design Pattern: Adapter Pattern
 */
namespace App\Contracts;

interface AvailabilityProviderInterface
{
    public function getAvailableSlots(string $token): array;
}